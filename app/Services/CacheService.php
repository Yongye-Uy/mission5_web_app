<?php
namespace App\Services;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;

class CacheService {
    const KEY_PRODUCTS = 'products_all';
    const KEY_CATEGORIES = 'categories_all';
    const KEY_PRODUCT_PREFIX = 'product_';
    const KEY_CATEGORY_PREFIX = 'category_';

    public function getProducts() {
        if (Cache::has(self::KEY_PRODUCTS)) {
            $cached = Cache::get(self::KEY_PRODUCTS);
            if ($cached instanceof Collection) {
                return $cached;
            }
            Cache::forget(self::KEY_PRODUCTS);
        }
        return collect();
    }

    public function getCategories() {
        if (Cache::has(self::KEY_CATEGORIES)) {
            $cached = Cache::get(self::KEY_CATEGORIES);
            if ($cached instanceof Collection) {
                return $cached;
            }
            Cache::forget(self::KEY_CATEGORIES);
        }
        return collect();
    }

    public function getProduct($id) {
        $products = $this->getProducts();
        return $products->firstWhere('id', $id);
    }
}