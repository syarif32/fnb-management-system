<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Attendance\AttendanceService;
use Illuminate\Http\Request;
use Exception;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    /**
     * Menangani proses Check-in Karyawan.
     */
    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'face_data' => 'nullable|string', 
        ]);

        try {
            $attendance = $this->attendanceService->checkIn($validated);

            return response()->json([
                'success' => true,
                'message' => 'Check-in berhasil. Selamat bekerja!',
                'data' => $attendance
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Menangani proses Check-out Karyawan.
     */
    public function checkOut(Request $request, $id)
    {
        try {
            $this->attendanceService->checkOut($id);

            return response()->json([
                'success' => true,
                'message' => 'Check-out berhasil. Terima kasih!'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Menampilkan riwayat absensi user yang sedang login.
     */
    public function history()
    {
        $history = auth()->user()->attendances()
            ->with('store:id,name')
            ->latest('date')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }
}