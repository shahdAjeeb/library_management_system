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

            // حقول البطاقة: للتحقق فقط، ما منخزنها
            'card_number'    => 'required_if:payment_method,card|nullable|digits:16',
            'cvv'            => 'required_if:payment_method,card|nullable|digits:3',
            'expiry_date'    => ['required_if:payment_method,card', 'nullable', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],

            'books'                => 'required|array|min:1',
            'books.*.book_id'      => 'required|integer|exists:books,id|distinct',
            'books.*.quantity'     => 'sometimes|integer|min:1',
            'books.*.return_date'  => 'required|date|after:today',
        ]);

        // التحقق من تاريخ انتهاء البطاقة
        if ($request->payment_method === 'card') {
            [$month, $year] = explode('/', $request->expiry_date);
            $expires = Carbon::createFromDate(2000 + (int) $year, (int) $month, 1)->endOfMonth();

            if ($expires->isPast()) {
                return response()->json(['message' => 'البطاقة منتهية الصلاحية'], 422);
            }
        }
        $order = DB::transaction(function () use ($request) {
            // ترتيب حسب book_id حتى ما يصير deadlock
            $items = collect($request->books)->sortBy('book_id');

            foreach ($items as $item) {
                $qty  = $item['quantity'] ?? 1;
                $book = Book::lockForUpdate()->find($item['book_id']);

                if ($book->freeQuantity - $book->reservedQuantity < $qty) {
                    throw ValidationException::withMessages([
                        'books' => "الكمية المطلوبة من '{$book->name}' غير متوفرة (المتاح: " . ($book->freeQuantity - $book->reservedQuantity) . ")",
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
            'message' => 'تم إنشاء الطلب بنجاح',
            'order'   => $order->load('books'),
        ], 201);
    }

    // طلباتي (المستخدم)
    public function myOrders(Request $request)
    {
        $orders = $request->user()->orders()->with('books')->latest()->get();

        return response()->json(['orders' => $orders], 200);
    }

    // كل الطلبات (صاحب المكتبة)
    public function index()
    {
        $orders = Order::with(['user', 'books'])->latest()->get();

        return response()->json(['orders' => $orders], 200);
    }

    // تغيير حالة الطلب + خصم الكميات (صاحب المكتبة)
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:preparing,sent,received',
        ]);

        // منع الرجوع للخلف أو تكرار نفس الحالة
        $flow = ['preparing' => 1, 'sent' => 2, 'received' => 3];

        if ($flow[$request->status] !== $flow[$order->status] + 1) {
            return response()->json([
                'message' => 'الانتقال غير مسموح، الحالة التالية المسموحة فقط',
            ], 422);
        }


        DB::transaction(function () use ($request, $order) {
            // الخصم مرة وحدة: عند الانتقال لـ "sent"
            if ($request->status === 'sent') {
                foreach ($order->books as $book) {
                    $quantity = $book->pivot->quantity;
                    $fresh    = Book::lockForUpdate()->find($book->id);

                    $fresh->decrement('freeQuantity', $quantity);
                    $fresh->decrement('reservedQuantity', $quantity);
                }
            }

            $order->update(['status' => $request->status]);
        });

        return response()->json([
            'message' => 'تم تحديث الحالة',
            'order'   => $order->fresh('books'),
        ], 200);
    }

    // تغيير حالة الدفع (صاحب المكتبة)
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate(['payment_status' => 'required|in:unpaid,paid']);

        $order->update(['payment_status' => $request->payment_status]);

        return response()->json(['message' => 'تم تحديث حالة الدفع', 'order' => $order], 200);
    }

    // تسجيل إرجاع كتاب من طلبية (صاحب المكتبة)
    public function returnBook(Order $order, Book $book)
    {
        if ($order->status !== 'received') {
            return response()->json([
                'message' => 'لا يمكن إرجاع كتاب من طلبية لم يتم استلامها بعد',
            ], 422);
        }

        $pivot = $order->books()->where('book_id', $book->id)->first()?->pivot;

        if (!$pivot) {
            return response()->json(['message' => 'الكتاب غير موجود ضمن هذه الطلبية'], 404);
        }

        if ($pivot->returned_at !== null) {
            return response()->json(['message' => 'تم إرجاع هذا الكتاب مسبقاً'], 422);
        }

        DB::transaction(function () use ($order, $book, $pivot) {
            $fresh = Book::lockForUpdate()->find($book->id);
            $fresh->increment('freeQuantity', $pivot->quantity);

            $order->books()->updateExistingPivot($book->id, [
                'returned_at' => now(),
            ]);
        });

        return response()->json([
            'message' => 'تم تسجيل إرجاع الكتاب وتحديث الكمية بنجاح',
        ], 200);
    }

}
// ملاحظات لتتجنبوا الأخطاء
// رقم البطاقة ابعتوه كنص ("4111...") مو رقم، حتى ما يضيع أي صفر بالبداية.
// ما تعملوا Order::create($request->all()) أبداً، لأنه بيمرر بيانات البطاقة، وإحنا بنبني المصفوفة يدوياً.
// ما تسجلوا الـ request بالـ log.
// لما بتعملوا الواجهة، حدا بيبعت حقول البطاقة بس لما يختار card.
// ما حطيت أرقام بطاقة حقيقية بالأمثلة، 4111111111111111 رقم اختباري معروف.

// جربوا وابعتولي النتيجة أو أي خطأ بيطلع، وبعدها منكمل بالإشعارات أو التقارير.
