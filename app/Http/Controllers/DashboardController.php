<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function stats()
    {

        $byStatus = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');


        $ordersByStatus = collect(['preparing', 'shipped', 'received', 'returned'])
            ->mapWithKeys(fn ($s) => [$s => $byStatus[$s] ?? 0]);

        return response()->json([
            'total_books'      => Book::count(),
            'total_categories' => Category::count(),
            'total_users'      => User::where('role', 'user')->count(),
            'total_orders'     => Order::count(),
            'orders_by_status' => $ordersByStatus,
        ], 200);
    }



    public function reports(Request $request)
    {
        $request->validate([
            'period' => 'nullable|in:week,month,year',
            'from'   => 'nullable|date',
            'to'     => 'nullable|date|after_or_equal:from',
        ]);

        // تحديد الفترة الزمنية (إما من-إلى أو أسبوع/شهر/سنة)
        if ($request->filled('from') && $request->filled('to')) {
            $from = Carbon::parse($request->from)->startOfDay();
            $to   = Carbon::parse($request->to)->endOfDay();
        } else {
            $to = Carbon::now()->endOfDay();
            $from = match ($request->query('period', 'month')) {
                'week'  => Carbon::now()->subWeek()->startOfDay(),
                'year'  => Carbon::now()->subYear()->startOfDay(),
                default => Carbon::now()->subMonth()->startOfDay(),
            };
        }

        // التقرير الأول: تقرير الطلبيات خلال الفترة
        $ordersQuery = Order::whereBetween('created_at', [$from, $to]);

        $ordersByStatus = (clone $ordersQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ordersReport = [
            'total_orders'  => (clone $ordersQuery)->count(),
            'paid_orders'   => (clone $ordersQuery)->where('payment_status', 'paid')->count(),
            'unpaid_orders' => (clone $ordersQuery)->where('payment_status', 'unpaid')->count(),
            'by_status'     => [
                'preparing' => $ordersByStatus['preparing'] ?? 0,
                'shipped'   => $ordersByStatus['shipped'] ?? 0,
                'received'  => $ordersByStatus['received'] ?? 0,
                'returned'  => $ordersByStatus['returned'] ?? 0,
            ],
        ];

        // التقرير الثاني: تقرير الكتب المستعارة خلال الفترة
        $nameColumn = app()->getLocale() === 'ar' ? 'books.name_ar' : 'books.name_en';

        $borrowedBooks = DB::table('book_order')
            ->join('orders', 'book_order.order_id', '=', 'orders.id')
            ->join('books', 'book_order.book_id', '=', 'books.id')
            ->whereBetween('orders.created_at', [$from, $to])
             ->whereIn('orders.status', ['shipped', 'received', 'returned'])
            ->select(
                'books.id as book_id',
                "{$nameColumn} as name",
                DB::raw('SUM(book_order.quantity) as total_borrowed')
            )
            ->groupBy('books.id', $nameColumn)
            ->orderByDesc('total_borrowed')
            ->get();

        $booksReport = [
            'total_borrowed_books' => (int) $borrowedBooks->sum('total_borrowed'),
            'most_borrowed_books'  => $borrowedBooks,
        ];

        return response()->json([
            'period' => [
                'from' => $from->toDateString(),
                'to'   => $to->toDateString(),
            ],
            'orders_report' => $ordersReport,
            'books_report'  => $booksReport,
        ], 200);
    }



}
