<!DOCTYPE html>
<html>
<head><title>{{ $product->name }}</title>
<style>
    body { font-family: sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; }
    .product-detail { border: 1px solid #ddd; padding: 30px; border-radius: 8px; background: #f9f9f9; }
    .price { font-size: 1.5em; color: #2c3e50; }
    .back-link { display: inline-block; margin-top: 20px; }
</style>
</head>
<body>
    <div class="product-detail">
        <h1>{{ $product->name }}</h1>
        <p>Category: {{ $product->category->name ?? 'Uncategorized' }}</p>
        <p class="price">${{ number_format($product->price, 2) }}</p>
        <p>Stock: {{ $product->stock }}</p>
        <p>{{ $product->description }}</p>
        <p>Status: {{ $product->is_active ? 'Active' : 'Inactive' }}</p>
        <a href="/" class="back-link">← Back to Home</a>
    </div>
</body>
</html>