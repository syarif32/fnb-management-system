<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'store_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'notes',
        'latitude',
        'longitude',
        'face_recognition_data' // Untuk menyimpan metadata hasil scan wajah
    ];

    protected $casts = [
        'date' => 'date',
        'status' => AttendanceStatus::class,
        'latitude' => 'double',
        'longitude' => 'double',
    ];

    /**
     * Relasi ke Karyawan/User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Toko tempat absen
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}