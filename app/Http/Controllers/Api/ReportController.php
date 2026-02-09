<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Mengambil data laporan Laba Rugi (Profit & Loss).
     */
    public function profitLoss(Request $request)
    {
        $storeId = $request->header('X-Store-Id');
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->query('end_date', Carbon::now()->endOfMonth());

        $store = Store::findOrFail($storeId);

        // Mengambil data pendapatan dari transaksi lunas
        $revenue = $store->transactions()
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        // Mengambil data biaya operasional
        $costs = $store->operationalCosts()
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount');

        // Menghitung HPP (Harga Pokok Penjualan) dari item yang terjual
        $cogs = $store->transactions()
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('items')
            ->get()
            ->sum(function ($transaction) {
                return $transaction->items->sum(fn($item) => $item->cost_price * $item->quantity);
            });

        return response()->json([
            'success' => true,
            'data' => [
                'revenue' => (float) $revenue,
                'operational_costs' => (float) $costs,
                'cogs' => (float) $cogs,
                'gross_profit' => (float) ($revenue - $cogs),
                'net_profit' => (float) ($revenue - $cogs - $costs),
                'period' => [
                    'start' => $startDate,
                    'end' => $endDate
                ]
            ]
        ]);
    }
}