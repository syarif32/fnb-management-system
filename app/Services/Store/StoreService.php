<?php

namespace App\Services\Store;

use App\Models\Store;
use App\Models\AttendanceSetting;
use Illuminate\Support\Facades\DB;

class StoreService
{
    /**
     * Memperbarui konfigurasi absensi dan geofencing toko.
     */
    public function updateAttendanceSettings(int $storeId, array $settings)
    {
        return AttendanceSetting::updateOrCreate(
            ['store_id' => $storeId],
            $settings
        );
    }

    /**
     * Memvalidasi apakah koordinat user berada dalam radius toko.
     */
    public function validateGeofence(Store $store, float $latitude, float $longitude): bool
    {
        // Menggunakan helper calculate_distance yang diasumsikan ada di Helpers/helpers.php
        $distance = calculate_distance(
            $latitude,
            $longitude,
            (float) $store->latitude,
            (float) $store->longitude
        );

        return $distance <= $store->geofence_radius;
    }
}