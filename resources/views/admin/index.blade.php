<!DOCTYPE html>
<html>
<head><title>Admin Panel</title>
<style>
    * { box-sizing: border-box; }
    body { font-family: Arial; max-width: 1200px; margin: 40px auto; padding: 20px; background: #f8f9fa; }
    .admin-nav { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
    .admin-nav a { background: #e9ecef; padding: 8px 16px; border-radius: 4px; text-decoration: none; color: #333; }
    .admin-nav a:hover { background: #dee2e6; }
    .admin-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
    @media (max-width: 768px) { .admin-grid { grid-template-columns: 1fr; } }
    .admin-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .admin-section h2 { margin-top: 0; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-weight: bold; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; }
    .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }
    .btn-primary { background: #007bff; color: white; }
    .btn-danger { background: #dc3545; color: white; }
    .btn-success { background: #28a745; color: white; }
    .btn-warning { background: #ffc107; color: #212529; }
    .alert-success { background: #d4edda; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb; color: #155724; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 8px; overflow: hidden; }
    th, td { border: 1px solid #dee2e6; padding: 10px; text-align: left; }
    th { background: #f8f9fa; }
    .table-actions form { display: inline; }
</style>
</head>
<body>
    <h1>🔐 Admin Panel</h1>
    <div class="admin-nav">
        <a href="/">← Home</a>
        <a href="/admin/clear-cache">🗑️ Clear Cache</a>
        <a href="/admin/refresh-cache">🔄 Load Cache from DB</a>
    </div>
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    <div class="admin-grid">
        <!-- Left: Add Product -->
        <div class="admin-section">
            <h2>➕ Add Product</h2>
            <form method="POST" action="/admin/products">
                @csrf
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" required>
                        <option value="">— Select —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Slug</label>
                    <input type="text" name="slug" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" required>
                </div>
                <div class="form-group">
                    <label><input type="checkbox" name="is_active" value="1" checked> Active</label>
                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>
        <!-- Right: Add Category -->
        <div class="admin-section">
            <h2>📂 Add Category</h2>
            <form method="POST" action="/admin/categories">
                @csrf
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Slug</label>
                    <input type="text" name="slug" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Add Category</button>
            </form>
        </div>
    </div>
    <!-- Product List -->
    <div class="admin-section">
        <h2>📋 Products</h2>
        @if($products->isEmpty())
            <p>No products yet.</p>
        @else
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->category->name ?? 'N/A' }}</td>
                            <td>${{ number_format($p->price, 2) }}</td>
                            <td>{{ $p->stock }}</td>
                            <td>{{ $p->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="table-actions">
                                <form method="POST" action="/admin/products/{{ $p->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>