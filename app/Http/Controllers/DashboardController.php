<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats()
    {

        $byStatus = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');


        $ordersByStatus = collect(['preparing', 'sent', 'received', 'returned'])
            ->mapWithKeys(fn ($s) => [$s => $byStatus[$s] ?? 0]);

        return response()->json([
            'total_books'      => Book::count(),
            'total_categories' => Category::count(),
            'total_users'      => User::where('role', 'user')->count(),
            'total_orders'     => Order::count(),
            'orders_by_status' => $ordersByStatus,
        ], 200);
    }
}
