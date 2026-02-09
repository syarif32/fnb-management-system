<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik di Dashboard Utama.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Mengambil store aktif (asumsi user memiliki store_id aktif di session atau pivot)
        $storeId = $request->header('X-Store-Id') ?? $user->stores()->first()?->id;
        
        if (!$storeId) {
            return Inertia::render('Dashboard/Index', [
                'stats' => null,
                'message' => 'Silahkan pilih atau buat toko terlebih dahulu.'
            ]);
        }

        $store = Store::findOrFail($storeId);
        $today = Carbon::today();

        return Inertia::render('Dashboard/Index', [
            'store' => $store,
            'stats' => [
                // Menggunakan helper profit harian yang sudah kita buat di Model Store
                'daily_profit' => $store->getDailyProfit($today),
                
                'today_transactions' => $store->transactions()
                    ->whereDate('created_at', $today)
                    ->count(),
                    
                'low_stock_products' => Product::where('store_id', $storeId)
                    ->where('track_stock', true)
                    ->whereRaw('stock_quantity <= min_stock')
                    ->count(),
                    
                'active_staff_count' => $store->attendances()
                    ->whereDate('date', $today)
                    ->whereNull('check_out')
                    ->count(),
            ],
            'recent_transactions' => $store->transactions()
                ->with('cashier:id,name')
                ->latest()
                ->take(5)
                ->get()
        ]);
    }
}