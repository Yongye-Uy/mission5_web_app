<?php
namespace App\Http\Controllers;
use App\Services\CacheService;

class HomeController extends Controller {
    protected $cacheService;
    public function __construct(CacheService $cacheService) {
        $this->cacheService = $cacheService;
    }
    public function index() {
        $products = $this->cacheService->getProducts();
        $categories = $this->cacheService->getCategories();
        return view('home', compact('products', 'categories'));
    }
    public function show($id) {
        $product = $this->cacheService->getProduct($id);
        if (!$product) abort(404);
        return view('product-show', compact('product'));
    }
}