<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;   // <--- ADD THIS

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::all();
        return view('admin.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $product = Product::create($validated);

        try {
            Http::timeout(5)->post(config('app.cache_manager_url') . '/api/refresh-all');
        } catch (\Exception $e) {
            Log::error('Cache manager unreachable: ' . $e->getMessage());
        }

        return redirect('/admin')->with('success', 'Product added! Cache manager notified.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        try {
            Http::timeout(5)->post(config('app.cache_manager_url') . '/api/refresh-all');
        } catch (\Exception $e) {
            Log::error('Cache manager unreachable: ' . $e->getMessage());
        }

        return redirect('/admin')->with('success', 'Product deleted! Cache manager notified.');
    }
}