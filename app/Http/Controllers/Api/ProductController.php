<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Product\ProductService;
use App\Services\Product\StockService;
use Illuminate\Http\Request;
use App\Enums\StockMovementType;
use App\Models\ProductCategory;
use Inertia\Inertia; // <--- TAMBAHKAN BARIS INI
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{
    protected $productService;
    protected $stockService;

    public function __construct(ProductService $productService, StockService $stockService)
    {
        $this->productService = $productService;
        $this->stockService = $stockService;
    }

    /**
     * Menampilkan daftar produk berdasarkan toko.
     */
   public function index(Request $request)
{
    // 1. Ambil user yang sedang login
    $user = auth()->user();

    // 2. Ambil toko pertama di mana user ini adalah pemiliknya (owner_id)
    // Atau jika Anda menggunakan tabel pivot: $user->stores()->first();
    $store = \App\Models\Store::where('owner_id', $user->id)->first();

    // JIKA MASIH REDIRECT, BERARTI $store DI ATAS NULL.
    // Mari kita buat pengaman agar kita tahu kenapa dia null:
    if (!$store) {
        // Cek apakah user punya toko sama sekali
        return Inertia::render('Product/Index', [
            'products' => [],
            'categories' => [],
            'store' => null,
            'message' => 'Anda belum memiliki toko. Silahkan buat toko di pengaturan.'
        ]);
    }

    // 3. Jika toko ada, ambil datanya
    $products = \App\Models\Product::where('store_id', $store->id)
        ->with('category')
        ->get();

    $categories = \App\Models\ProductCategory::where('store_id', $store->id)->get();

    return Inertia::render('Product/Index', [
        'products' => $products,
        'categories' => $categories,
        'store' => $store,
        'auth' => ['user' => $user]
    ]);
}
    /**
     * Menyimpan produk baru dengan gambar.
     */
//     public function store(Request $request)
// {
//     $validated = $request->validate([
//         'store_id' => 'required|exists:stores,id',
//         'category_id' => 'required|exists:product_categories,id',
//         'name' => 'required|string|max:255',
//         'cost_price' => 'required|numeric|min:0',
//         'selling_price' => 'required|numeric|gt:cost_price',
//         'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
//         'track_stock' => 'required|boolean',
//         'stock_quantity' => 'nullable|integer|min:0',
//         'min_stock' => 'nullable|integer|min:0',
//     ]);

//     // Proses simpan lewat Service
//     $product = $this->productService->createProduct($validated);

//     // GANTI return response()->json(...) MENJADI REDIRECT DI BAWAH INI:
//     return redirect()->route('inventory')->with('message', 'Produk berhasil ditambahkan!');
// }
// app/Http/Controllers/Api/ProductController.php

public function store(Request $request)
{
    $validated = $request->validate([
        'store_id'       => 'required|exists:stores,id',
        'category_id'    => 'required|exists:categories,id', // Sesuaikan dengan nama tabel Anda
        'name'           => 'required|string|max:255',
        'cost_price'     => 'required|numeric|min:0',
        'selling_price'  => 'required|numeric|min:0',
        'stock_quantity' => 'required|integer|min:0',
        'min_stock'      => 'nullable|integer|min:0',
        'track_stock'    => 'boolean',
        'image'          => 'nullable|image|max:2048', 
    ]);

    // Automatisasi SKU jika tidak diinput di form (karena di form React Anda tidak ada input SKU)
    $validated['sku'] = 'PRD-' . strtoupper(uniqid());

    if ($request->hasFile('image')) {
        $validated['image_path'] = $request->file('image')->store('products', 'public');
    }

    $product = \App\Models\Product::create($validated);

    // Jika stok awal diisi, catat sebagai log masuk perdana
    if ($product->stock_quantity > 0) {
        app(\App\Services\Product\StockService::class)->adjustStock(
            $product,
            $product->stock_quantity,
            'in',
            'Stok awal saat pembuatan produk'
        );
    }

    return redirect()->back()->with('message', 'Produk berhasil ditambahkan!');
}

public function update(Request $request, Product $product)
{
    // Logic untuk update produk (mendukung spoofing method PUT dari form)
    $validated = $request->validate([
        'category_id'    => 'required|exists:categories,id',
        'name'           => 'required|string|max:255',
        'cost_price'     => 'required|numeric|min:0',
        'selling_price'  => 'required|numeric|min:0',
        'min_stock'      => 'nullable|integer|min:0',
        'track_stock'    => 'boolean',
        'image'          => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image_path'] = $request->file('image')->store('products', 'public');
    }

    $product->update($validated);

    return redirect()->back()->with('message', 'Produk berhasil diperbarui!');
}

    /**
     * Update Stok secara manual (Adjustment/Restock).
     */
    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'type' => 'required|string|in:in,out', // in untuk restock, out untuk adjustment
            'notes' => 'nullable|string'
        ]);

        $type = $validated['type'] === 'in' ? StockMovementType::IN : StockMovementType::ADJUSTMENT;

        $this->stockService->adjustStock(
            $product->id, 
            $validated['quantity'], 
            $type, 
            $validated['notes']
        );

        return response()->json([
            'success' => true,
            'message' => 'Stok berhasil diperbarui',
            'new_stock' => $product->fresh()->stock_quantity
        ]);
    }
    // app/Http/Controllers/Api/ProductController.php

public function adjustStock(Request $request, \App\Models\Product $product)
{
    $validated = $request->validate([
        'quantity' => 'required|integer|min:1',
        'type' => 'required|in:in,out,adjustment,damage',
        'notes' => 'nullable|string|max:255',
    ]);

    // Gunakan StockService yang kita bahas sebelumnya
    app(\App\Services\Product\StockService::class)->adjustStock(
        $product,
        $validated['quantity'],
        $validated['type'],
        $validated['notes']
    );

    return redirect()->back()->with('message', 'Stok berhasil diperbarui!');
}
}