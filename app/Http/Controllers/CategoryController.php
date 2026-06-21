<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller {
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories',
            'description' => 'nullable|string',
        ]);
        $category = Category::create($validated);

        // Notify cache manager
        try {
            Http::timeout(5)->post(config('app.cache_manager_url') . '/api/refresh-all');
        } catch (\Exception $e) {
            Log::error('Cache manager unreachable: ' . $e->getMessage());
        }

        return redirect('/admin')->with('success', 'Category created!');
    }

    public function destroy($id) {
        $category = Category::findOrFail($id);
        $category->delete();

        try {
            Http::timeout(5)->post(config('app.cache_manager_url') . '/api/refresh-all');
        } catch (\Exception $e) {
            Log::error('Cache manager unreachable: ' . $e->getMessage());
        }

        return redirect('/admin')->with('success', 'Category deleted!');
    }
}