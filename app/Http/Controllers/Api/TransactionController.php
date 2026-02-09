<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Transaction\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class TransactionController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }
  public function index()
{
    // Ambil SEMUA produk tanpa filter store_id untuk memastikan jalur data aman
    $products = \App\Models\Product::with('category')->get();
    
    // Ambil SEMUA kategori
    $categories = \App\Models\ProductCategory::all();
    
    // Ambil toko pertama saja sebagai dummy
    $store = \App\Models\Store::first();

    return \Inertia\Inertia::render('Transaction/POS', [
        'products'   => $products,
        'categories' => $categories,
        'store'      => $store,
        'auth'       => ['user' => auth()->user()]
    ]);
}
    /**
     * Store a new transaction.
     */
   
public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'payment_method' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
        ]);

        $this->transactionService->createTransaction([
            'store_id' => $validated['store_id'],
            'cashier_id' => auth()->id(),
            'payment_method' => $validated['payment_method'],
            'total_amount' => $validated['total_amount'],
            'payment_status' => 'paid',
            'completed_at' => now(),
        ], $validated['items']);

        return redirect()->back()->with('message', 'Transaksi Berhasil!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors());
    }
}
}