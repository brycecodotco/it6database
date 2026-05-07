@extends('layouts.app')

@section('content')
    <!-- TOP CARD: Add Multiple Products -->
    <div class="card card-dakki mx-auto" style="max-width: 900px;">
        <div class="card-header">ADD MULTIPLE PRODUCTS</div>

        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <!-- Input Area -->
                <div class="row g-2 mb-3 bg-light p-3 border rounded align-items-center">
                    <div class="col-md-3"><input type="text" id="skuInput" class="form-control form-control-sm"
                            placeholder="SKU ID"></div>
                    <div class="col-md-3"><input type="text" id="nameInput" class="form-control form-control-sm"
                            placeholder="Product Name"></div>
                    <div class="col-md-3">
                        <select id="catInput" class="form-select form-select-sm">
                            <option value="" disabled selected>-- Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2"><input type="number" step="0.01" id="priceInput"
                            class="form-control form-control-sm" placeholder="Price"></div>
                    <div class="col-md-1"><button type="button" class="btn btn-secondary btn-sm w-100"
                            onclick="addProduct()">Add</button></div>
                </div>

                <!-- Staging Table -->
                <table class="table table-sm table-bordered mb-4" id="prodTable">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th style="width: 80px;">Action</th>
                        </tr>
                    </thead>
                    <tbody><!-- JS injects rows here --></tbody>
                </table>

                <button type="submit" class="btn btn-dakki w-100 py-2 mb-2">SUBMIT ALL PRODUCTS</button>
            </form>
        </div>
    </div>

    <!-- BOTTOM CARD: Products Database -->
    <div class="card card-dakki mx-auto mt-4" style="max-width: 900px;">
        <div class="card-header text-dakki-blue border-bottom">Products Database</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>SKU ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $product->item_code }}</span></td>
                                <td class="fw-bold">{{ $product->name }}</td>
                                <td>{{ $product->category }}</td>
                                <td class="text-success fw-bold">₱{{ number_format($product->price, 2) }}</td>
                                <td>
                                    <!-- Edit Button -->
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#editProduct{{ $product->id }}">Edit</button>

                                    <!-- Delete Form -->
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- EDIT MODALS (OUTSIDE THE TABLE) -->
            @foreach($products as $product)
                <div class="modal fade" id="editProduct{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('products.update', $product->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header bg-dakki-blue text-white">
                                    <h5 class="modal-title">Edit Product</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label>SKU ID</label>
                                        <input type="text" name="item_code" class="form-control"
                                            value="{{ $product->item_code }}" required>
                                    </div>
                                    <div class="mb-2">
                                        <label>Product Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $product->name }}"
                                            required>
                                    </div>
                                    <div class="mb-2">
                                        <label>Category</label>
                                        <select name="category" class="form-select" required>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->category_name }}" {{ $product->category == $category->category_name ? 'selected' : '' }}>
                                                    {{ $category->category_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label>Price</label>
                                        <input type="number" step="0.01" name="price" class="form-control"
                                            value="{{ $product->price }}" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-dakki w-100">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        let pIndex = 0;
        function addProduct() {
            let sku = document.getElementById('skuInput').value.trim();
            let name = document.getElementById('nameInput').value.trim();
            let cat = document.getElementById('catInput').value;
            let price = document.getElementById('priceInput').value;

            if (!sku || !name || !cat || !price) { alert("Please fill out all product fields before adding."); return; }

            let tbody = document.querySelector('#prodTable tbody');
            let tr = document.createElement('tr');

            // Generate hidden inputs for Laravel array validation
            tr.innerHTML = `
                    <td>${sku} <input type="hidden" name="products[${pIndex}][item_code]" value="${sku}"></td>
                    <td>${name} <input type="hidden" name="products[${pIndex}][name]" value="${name}"></td>
                    <td>${cat} <input type="hidden" name="products[${pIndex}][category]" value="${cat}"></td>
                    <td>₱${price} <input type="hidden" name="products[${pIndex}][price]" value="${price}"></td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">Remove</button></td>
                `;

            tbody.appendChild(tr);
            pIndex++;

            // Clear inputs for the next product
            document.getElementById('skuInput').value = '';
            document.getElementById('nameInput').value = '';
            document.getElementById('catInput').selectedIndex = 0;
            document.getElementById('priceInput').value = '';
            document.getElementById('skuInput').focus();
        }
    </script>
@endsection