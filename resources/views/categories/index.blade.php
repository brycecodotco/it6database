@extends('layout')

@section('content')
    <div class="card">
        <div class="card-header">Add New Category</div>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <input type="text" name="category_name" placeholder="Category Name" required>
            </div>
            <button type="submit" class="btn-submit" style="margin-top: 15px;">Save Category</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">Product Categories</div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->category_id }}</td>
                        <td>{{ $category->category_name }}</td>
                        <td>
                            <a href="{{ route('categories.edit', $category->category_id) }}" class="btn-small"
                                style="background: #3498db; color: white; text-decoration: none; padding: 5px 10px; border-radius: 4px;">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category->category_id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-small"
                                    style="background: #e74c3c; border: none; color: white; padding: 5px 10px; border-radius: 4px;">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection