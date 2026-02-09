<?php

namespace App\Services\Attendance;

use App\Models\Attendance;
use App\Models\Store;
use App\Enums\AttendanceStatus;
use Exception;

class AttendanceService
{
    /**
     * Memproses Check-in Karyawan.
     */
    public function checkIn(array $data)
    {
        $store = Store::findOrFail($data['store_id']);

        // 1. Validasi Geofencing
        if (!$store->isWithinGeofence($data['latitude'], $data['longitude'])) {
            throw new Exception("Anda berada di luar radius toko.");
        }

        // 2. Cek apakah sudah absen hari ini
        $alreadyCheckedIn = Attendance::where('user_id', auth()->id())
            ->where('date', now()->toDateString())
            ->exists();

        if ($alreadyCheckedIn) {
            throw new Exception("Anda sudah melakukan check-in hari ini.");
        }

        return Attendance::create([
            'user_id' => auth()->id(),
            'store_id' => $data['store_id'],
            'date' => now()->toDateString(),
            'check_in' => now()->toTimeString(),
            'status' => AttendanceStatus::PRESENT,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'face_recognition_data' => $data['face_data'] ?? null
        ]);
    }

    /**
     * Memproses Check-out Karyawan.
     */
    public function checkOut(int $attendanceId)
    {
        $attendance = Attendance::findOrFail($attendanceId);
        
        if ($attendance->check_out) {
            throw new Exception("Anda sudah melakukan check-out.");
        }

        return $attendance->update([
            'check_out' => now()->toTimeString()
        ]);
    }
}