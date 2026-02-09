<?php

namespace App\Http\Controllers\Dashboard; // Pastikan ini tepat seperti ini

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();

        $stats = [
            'total_revenue' => Transaction::where('created_at', '>=', $today)->sum('total_amount'),
            'total_orders'  => Transaction::where('created_at', '>=', $today)->count(),
            'total_profit'  => TransactionItem::where('created_at', '>=', $today)->sum('profit_amount'),
        ];

        $recentTransactions = Transaction::latest()->take(5)->get();

        $bestSeller = TransactionItem::select('product_name', DB::raw('SUM(quantity) as total_qty'))
            ->where('created_at', '>=', $today)
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->first();

        return Inertia::render('Dashboard/Index', [
            'stats' => $stats,
            'recentTransactions' => $recentTransactions,
            'bestSeller' => $bestSeller
        ]);
    }
}