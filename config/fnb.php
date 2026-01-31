<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Face Recognition Settings
    |--------------------------------------------------------------------------
    */
    'face_recognition' => [
        'enabled' => env('FACE_RECOGNITION_ENABLED', true),
        'threshold' => env('FACE_RECOGNITION_THRESHOLD', 0.6),
    ],

    /*
    |--------------------------------------------------------------------------
    | Geofencing Settings
    |--------------------------------------------------------------------------
    */
    'geofencing' => [
        'enabled' => env('GEOFENCE_ENABLED', true),
        'default_radius' => env('GEOFENCE_RADIUS', 100), // meters
    ],

    /*
    |--------------------------------------------------------------------------
    | Transaction Settings
    |--------------------------------------------------------------------------
    */
    'transaction' => [
        'hash_algorithm' => env('TRANSACTION_HASH_ALGORITHM', 'sha256'),
        'allow_edit' => env('TRANSACTION_ALLOW_EDIT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Attendance Settings
    |--------------------------------------------------------------------------
    */
    'attendance' => [
        'late_threshold' => env('ATTENDANCE_LATE_THRESHOLD', 15), // minutes
        'gps_enabled' => env('ATTENDANCE_GPS_ENABLED', true),
        'face_required' => env('ATTENDANCE_FACE_REQUIRED', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Order Settings
    |--------------------------------------------------------------------------
    */
    'order' => [
        'guest_expiry_hours' => env('ORDER_GUEST_EXPIRY_HOURS', 2),
        'bulk_minimum' => env('ORDER_BULK_MINIMUM', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Financial Settings
    |--------------------------------------------------------------------------
    */
    'financial' => [
        'tax_percentage' => env('TAX_PERCENTAGE', 11),
        'service_charge_percentage' => env('SERVICE_CHARGE_PERCENTAGE', 5),
        'currency' => 'IDR',
        'currency_symbol' => 'Rp',
    ],
];
