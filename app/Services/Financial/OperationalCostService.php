<?php

namespace App\Services\Financial;

use App\Models\OperationalCost;
use Illuminate\Support\Facades\DB;

class OperationalCostService
{
    /**
     * Mencatat biaya operasional baru.
     */
    public function recordCost(array $data)
    {
        return OperationalCost::create($data);
    }

    /**
     * Mendapatkan total pengeluaran toko dalam periode tertentu.
     */
    public function getTotalCosts(int $storeId, $startDate, $endDate)
    {
        return OperationalCost::where('store_id', $storeId)
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount');
    }
}