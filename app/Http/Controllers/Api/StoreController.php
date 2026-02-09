<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Services\Store\StoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class StoreController extends Controller
{
    protected $storeService;

    public function __construct(StoreService $storeService)
    {
        $this->storeService = $storeService;
    }

    /**
     * Menampilkan daftar toko yang dimiliki user.
     */
    public function index()
    {
        $stores = auth()->user()->ownedStores()->withCount('products')->get();
        
        return response()->json([
            'success' => true,
            'data' => $stores
        ]);
        $store = \App\Models\Store::where('owner_id', auth()->id())->first();

    return \Inertia\Inertia::render('Settings/Index', [
        'store' => $store
    ]);
    }

    /**
     * Menyimpan data toko baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'geofence_radius' => 'required|integer|min:50',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'operating_days' => 'nullable|array',
        ]);

        $store = Store::create(array_merge($validated, [
            'owner_id' => auth()->id(),
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'is_active' => true
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Toko berhasil dibuat',
            'data' => $store
        ], 201);
    }

    /**
     * Memperbarui pengaturan absensi (Geofencing).
     */
    public function updateSettings(Request $request, Store $store)
    {
        $this->authorize('update', $store);

        $validated = $request->validate([
            'is_active' => 'required|boolean',
            'grace_period' => 'required|integer',
            'radius' => 'required|integer',
            'tax_percentage' => 'required|numeric|min:0',
            'service_charge_percentage' => 'required|numeric|min:0',
        ]);

        $settings = $this->storeService->updateAttendanceSettings($store->id, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan toko diperbarui',
            'data' => $settings
        ]);
    }

}