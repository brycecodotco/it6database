@extends('layout')

@section('content')
    <div class="card">
        <div class="card-header">Edit Product: {{ $product->ProductName }}</div>
        <form action="{{ route('products.update', $product->SKU_ID) }}" method="POST" style="padding: 20px;">
            @csrf
            @method('PUT') <div class="form-row">
                <input type="text" name="ProductName" value="{{ $product->ProductName }}" required>
                <select name="Category" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->category_name }}" {{ $product->Category == $cat->category_name ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-row" style="margin-top: 15px;">
                <input type="number" step="0.01" name="UnitPrice" value="{{ $product->UnitPrice }}" required>
            </div>

            <button type="submit" class="btn-submit" style="margin-top: 15px;">Update Product</button>
            <a href="{{ route('products.index') }}" style="margin-left: 15px; 
              text-decoration: none; 
              color: #2196F3; 
              font-weight: bold; 
              font-size: 14px;">
                <i class="fa-solid fa-arrow-left"></i> Back to Catalog
            </a>
        </form>
    </div>
@endsection