@extends('layouts.app')

@section('content')
    <!-- TOP CARD: Add Multiple Categories Form -->
    <div class="card card-dakki mx-auto" style="max-width: 900px;">
        <div class="card-header">ADD MULTIPLE CATEGORIES</div>
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST" id="categoryForm">
                @csrf

                <!-- Input Row -->
                <div class="row g-2 mb-3 bg-light p-3 border rounded">
                    <div class="col-md-9">
                        <input type="text" id="catNameInput" class="form-control"
                            placeholder="Enter Category Name (e.g. Electronics)">
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-secondary w-100" onclick="addCategory()">Add to List</button>
                    </div>
                </div>

                <!-- Staging Table -->
                <table class="table table-sm table-bordered mb-4" id="catTable">
                    <thead class="table-light">
                        <tr>
                            <th>Category Name</th>
                            <th style="width: 80px;">Action</th>
                        </tr>
                    </thead>
                    <tbody><!-- JS injects rows here --></tbody>
                </table>

                <button type="submit" class="btn btn-dakki w-100 py-2">SUBMIT ALL CATEGORIES</button>
            </form>
        </div>
    </div>

    <!-- BOTTOM CARD: Categories Database -->
    <div class="card card-dakki mx-auto mt-4" style="max-width: 900px;">
        <div class="card-header text-dakki-blue border-bottom">Categories Database</div>
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th style="width:150px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->category_id }}</td>
                            <td>{{ $category->category_name }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#editCategory{{ $category->category_id }}">Edit</button>
                                <form action="{{ route('categories.destroy', $category->category_id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Delete this category?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- EDIT MODALS -->
            @foreach($categories as $category)
                <div class="modal fade" id="editCategory{{ $category->category_id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('categories.update', $category->category_id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header bg-dakki-blue text-white">
                                    <h5 class="modal-title">Edit Category</h5>
                                </div>
                                <div class="modal-body">
                                    <input type="text" name="category_name" class="form-control"
                                        value="{{ $category->category_name }}" required>
                                </div>
                                <div class="modal-footer"><button type="submit" class="btn btn-dakki w-100">Save</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        let catIndex = 0;
        function addCategory() {
            let nameInput = document.getElementById('catNameInput');
            let name = nameInput.value.trim();

            if (!name) { alert("Please enter a category name."); return; }

            let tbody = document.querySelector('#catTable tbody');
            let tr = document.createElement('tr');

            tr.innerHTML = `
                    <td>${name} <input type="hidden" name="categories[${catIndex}][category_name]" value="${name}"></td>
                    <td><button type="button" class="btn btn-sm btn-danger w-100" onclick="this.closest('tr').remove()">Remove</button></td>
                `;

            tbody.appendChild(tr);
            catIndex++;
            nameInput.value = '';
            nameInput.focus();
        }
    </script>
@endsection