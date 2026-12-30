<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // إنشاء طلب
    public function store(Request $request)
    {
        $request->validate([
            'address'        => 'required|string|max:255',
            'payment_method' => 'required|in:cash,card',

            'card_number'    => 'required_if:payment_method,card|nullable|digits:16',
            'cvv'            => 'required_if:payment_method,card|nullable|digits:3',
            'expiry_date'    => ['required_if:payment_method,card', 'nullable', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],

            'books'               => 'required|array|min:1',
            'books.*.book_id'     => 'required|integer|exists:books,id|distinct',
            'books.*.quantity'    => 'sometimes|integer|min:1',
            'books.*.return_date' => 'required|date|after:today',
        ]);

        if ($request->payment_method === 'card') {
            [$month, $year] = explode('/', $request->expiry_date);
            $expires = Carbon::createFromDate(2000 + (int) $year, (int) $month, 1)->endOfMonth();

            if ($expires->isPast()) {
                return response()->json(['message' => __('messages.card_expired')], 422);
            }
        }

        $order = DB::transaction(function () use ($request) {

            $items = collect($request->books)->sortBy('book_id');

            foreach ($items as $item) {
                $qty  = $item['quantity'] ?? 1;
                $book = Book::lockForUpdate()->find($item['book_id']);

                if ($book->freeQuantity - $book->reservedQuantity < $qty) {
                    throw ValidationException::withMessages([
                        'books' => __('messages.qty_unavailable', [
                            'name'      => $book->name,
                            'available' => $book->freeQuantity - $book->reservedQuantity,
                        ]),
                    ]);
                }

                $book->increment('reservedQuantity', $qty);
            }

            $order = Order::create([
                'user_id'        => $request->user()->id,
                'address'        => $request->address,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'card' ? 'paid' : 'unpaid',
            ]);

            foreach ($items as $item) {
                $order->books()->attach($item['book_id'], [
                    'quantity'    => $item['quantity'] ?? 1,
                    'return_date' => $item['return_date'],
                ]);
            }

            return $order;
        });

        return response()->json([
            'message' => __('messages.order_created'),
            'order'   => $order->load('books'),
        ], 201);
    }


    // كل طلبات المستخدم الحالية (قيد التحضير، مرسل، مستلم فقط)
    public function myOrders(Request $request)
    {
        $orders = $request->user()->orders()->with('books')
            ->where('status', '!=', 'returned')
            ->latest()
            ->get();

        return response()->json(['orders' => $orders], 200);
    }


        // الكتب المرجعة بشكل فردي للمستخدم
    public function returnedBooks(Request $request)
    {
        $orders = $request->user()->orders()
            ->with(['books' => fn ($q) => $q->wherePivotNotNull('returned_at')])
            ->whereHas('books', fn ($q) => $q->whereNotNull('book_order.returned_at'))
            ->latest()
            ->get();

        $returnedBooks = $orders->flatMap(function ($order) {
            return $order->books->map(function ($book) use ($order) {
                return [
                    'order_id'    => $order->id,
                    'book_id'     => $book->id,
                    'name'        => $book->name,
                    'author'      => $book->author,
                    'image_url'   => $book->image_url,
                    'quantity'    => $book->pivot->quantity,
                    'return_date' => $book->pivot->return_date,
                    'returned_at' => $book->pivot->returned_at,
                ];
            });
        })->values();

        return response()->json(['returned_books' => $returnedBooks], 200);
    }


    // كل الطلبات (أدمن)
    public function index()
    {
        $orders = Order::with(['user', 'books'])->latest()->get();

        return response()->json(['orders' => $orders], 200);
    }


    // تغيير الحالة (أدمن): preparing -> shipped -> received
    // الانتقال إلى returned يتم فقط عبر returnBook
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:preparing,shipped,received',
        ]);

        $flow = ['preparing' => 1, 'shipped' => 2, 'received' => 3, 'returned' => 4];

        $order = DB::transaction(function () use ($request, $order, $flow) {

            // قفل الطلب: يمنع الخصم مرتين لو انضغطت "sent" مرتين بنفس اللحظة
            $locked = Order::lockForUpdate()->find($order->id);

            if ($flow[$request->status] !== $flow[$locked->status] + 1) {
                throw ValidationException::withMessages([
                    'status' => __('messages.invalid_transition'),
                ]);
            }

            if ($request->status === 'shipped') {
                foreach ($locked->books as $book) {
                    $quantity = $book->pivot->quantity;
                    $fresh    = Book::lockForUpdate()->find($book->id);

                    $fresh->decrement('freeQuantity', $quantity);
                    $fresh->decrement('reservedQuantity', $quantity);
                }
            }

            $locked->update(['status' => $request->status]);

            return $locked;
        });

        return response()->json([
            'message' => __('messages.status_updated'),
            'order'   => $order->fresh('books'),
        ], 200);
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate(['payment_status' => 'required|in:unpaid,paid']);

        $order->update(['payment_status' => $request->payment_status]);

        return response()->json([
            'message' => __('messages.payment_updated'),
            'order'   => $order,
        ], 200);
    }

    // إرجاع كتاب (أدمن)
    public function returnBook(Order $order, Book $book)
    {
        if ($order->status !== 'received') {
            return response()->json(['message' => __('messages.order_not_received')], 422);
        }

        if (!$order->books()->wherePivot('book_id', $book->id)->exists()) {
            return response()->json(['message' => __('messages.book_not_in_order')], 404);
        }

        DB::transaction(function () use ($order, $book) {
            $row = DB::table('book_order')
                ->where('order_id', $order->id)
                ->where('book_id', $book->id)
                ->lockForUpdate()
                ->first();

            if ($row->returned_at !== null) {
                throw ValidationException::withMessages([
                    'book' => __('messages.book_already_returned'),
                ]);
            }

            Book::lockForUpdate()->find($book->id)->increment('freeQuantity', $row->quantity);

            DB::table('book_order')->where('id', $row->id)
                ->update(['returned_at' => now(), 'updated_at' => now()]);

            $remaining = DB::table('book_order')
                ->where('order_id', $order->id)
                ->whereNull('returned_at')
                ->count();

            if ($remaining === 0) {
                $order->update(['status' => 'returned']);
            }
        });

        return response()->json([
            'message'      => __('messages.book_returned'),
            'order_status' => $order->fresh()->status,
        ], 200);
    }
}
