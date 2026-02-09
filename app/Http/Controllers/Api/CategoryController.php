<?php

namespace App\Http\Controllers\Api;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'name'     => 'required|string|max:100',
        ]);

        $category = Category::create($validated);

        return response()->json([
            'message' => 'Kategori baru berhasil ditambahkan!',
            'data'    => $category,
        ], 201);
    }
}