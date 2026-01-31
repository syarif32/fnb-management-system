<?php

if (!function_exists('format_currency')) {
    /**
     * Format number as currency (IDR)
     */
    function format_currency($amount, $showSymbol = true): string
    {
        $formatted = number_format($amount, 0, ',', '.');
        return $showSymbol ? 'Rp ' . $formatted : $formatted;
    }
}

if (!function_exists('calculate_distance')) {
    /**
     * Calculate distance between two coordinates using Haversine formula
     * Returns distance in meters
     */
    function calculate_distance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000; // meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }
}

if (!function_exists('generate_transaction_number')) {
    /**
     * Generate unique transaction number
     * Format: TRX-YYYYMMDD-XXXXX
     */
    function generate_transaction_number(): string
    {
        $date = now()->format('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5));
        return "TRX-{$date}-{$random}";
    }
}

if (!function_exists('generate_order_number')) {
    /**
     * Generate unique order number
     * Format: ORD-YYYYMMDD-XXXXX
     */
    function generate_order_number(): string
    {
        $date = now()->format('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5));
        return "ORD-{$date}-{$random}";
    }
}

if (!function_exists('generate_sku')) {
    /**
     * Generate product SKU
     * Format: PRD-XXXXX
     */
    function generate_sku(): string
    {
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        return "PRD-{$random}";
    }
}

if (!function_exists('calculate_transaction_hash')) {
    /**
     * Calculate transaction hash for immutability
     */
    function calculate_transaction_hash($transactionId, $data, $previousHash = null): string
    {
        $hashData = [
            'id' => $transactionId,
            'data' => $data,
            'previous_hash' => $previousHash,
            'timestamp' => now()->timestamp,
        ];
        
        return hash(config('app.transaction_hash_algorithm', 'sha256'), json_encode($hashData));
    }
}

if (!function_exists('is_within_geofence')) {
    /**
     * Check if coordinates are within geofence
     */
    function is_within_geofence($userLat, $userLon, $storeLat, $storeLon, $radius): bool
    {
        $distance = calculate_distance($userLat, $userLon, $storeLat, $storeLon);
        return $distance <= $radius;
    }
}

if (!function_exists('calculate_profit')) {
    /**
     * Calculate profit amount
     */
    function calculate_profit($sellingPrice, $costPrice, $quantity = 1): float
    {
        return ($sellingPrice - $costPrice) * $quantity;
    }
}

if (!function_exists('calculate_discount')) {
    /**
     * Calculate discount amount
     */
    function calculate_discount($amount, $percentage): float
    {
        return ($amount * $percentage) / 100;
    }
}

if (!function_exists('is_late')) {
    /**
     * Check if check-in time is late
     */
    function is_late($checkInTime, $expectedTime, $thresholdMinutes = 15): bool
    {
        $checkIn = \Carbon\Carbon::parse($checkInTime);
        $expected = \Carbon\Carbon::parse($expectedTime);
        
        return $checkIn->diffInMinutes($expected, false) > $thresholdMinutes;
    }
}

if (!function_exists('slugify')) {
    /**
     * Create URL-friendly slug
     */
    function slugify($text): string
    {
        return \Illuminate\Support\Str::slug($text);
    }
}

if (!function_exists('percentage')) {
    /**
     * Calculate percentage
     */
    function percentage($part, $total): float
    {
        if ($total == 0) return 0;
        return ($part / $total) * 100;
    }
}
