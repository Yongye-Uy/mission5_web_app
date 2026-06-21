<!DOCTYPE html>
<html>
<head><title>Product Catalog</title>
<style>
    body { font-family: sans-serif; max-width: 1200px; margin: 40px auto; padding: 20px; }
    .product-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; }
    .card { border: 1px solid #ddd; padding: 15px; border-radius: 8px; }
    .price { font-weight: bold; color: #2c3e50; }
    .category { color: #7f8c8d; }
</style>
</head>
<body>
    <h1>🛒 Product Catalog</h1>
    <h2>Categories</h2>
    <ul>
        @foreach($categories as $cat)
            <li>{{ $cat->name }} ({{ $cat->products->count() }})</li>
        @endforeach
    </ul>
    <h2>Products</h2>
    <div class="product-grid">
        @forelse($products as $p)
            <div class="card">
                <h3>{{ $p->name }}</h3>
                <p class="category">{{ $p->category->name ?? 'Uncategorized' }}</p>
                <p class="price">${{ number_format($p->price, 2) }}</p>
                <p>Stock: {{ $p->stock }}</p>
                <a href="/product/{{ $p->id }}">View</a>
            </div>
        @empty
            <p>No products available. Please ask admin to load cache from database.</p>
        @endforelse
    </div>
    <p><a href="/admin">🔐 Admin Panel</a></p>
</body>
</html>