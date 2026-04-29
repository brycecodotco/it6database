@extends('layout')

@section('content')
    <div class="card">
        <div class="card-header">Add New Product</div>
        <form action="{{ route('products.store') }}" method="POST" style="padding: 20px;">
            @csrf
            <div class="form-row">
                <input type="text" name="SKU_ID" placeholder="SKU ID" required>
                <input type="text" name="ProductName" placeholder="Product Name" required>
            </div>
            <div class="form-row" style="margin-top: 15px;">
                <select name="Category" required>
                    <option value="" disabled selected>Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                    @endforeach
                </select>

                <input type="number" step="0.01" name="UnitPrice" placeholder="Unit Price" required>
            </div>
            <button type="submit" class="btn-submit" style="margin-top: 15px;">Add Product to Catalog</button>
        </form>
    </div>

    <div class="card" style="margin-top: 20px;">
        <div class="card-header">Products Database</div>
        <table>
            <thead>
                <tr>
                    <th>SKU ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Unit Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->SKU_ID }}</td>
                        <td>{{ $product->ProductName }}</td>
                        <td>{{ $product->Category }}</td>
                        <td>₱{{ number_format($product->UnitPrice, 2) }}</td>
                        <td style="display: flex; gap: 10px;">
                            <a href="{{ route('products.edit', $product->SKU_ID) }}" class="btn-small"
                                style="background: #ffc107; color: #000; text-decoration: none; padding: 5px 10px; border-radius: 4px;">Edit</a>

                            <form action="{{ route('products.destroy', $product->SKU_ID) }}" method="POST"
                                onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-small"
                                    style="background: #dc3545; color: #fff; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection