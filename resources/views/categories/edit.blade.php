@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">Edit Category</div>
    <form action="{{ route('categories.update', $category->category_id) }}" method="POST" style="padding: 20px;">
        @csrf
        @method('PUT')
        <input type="text" name="category_name" value="{{ $category->category_name }}" required style="width: 100%; padding: 10px; margin-bottom: 10px;">
        <button type="submit" class="btn-submit">Update Category</button>
        <a href="{{ route('categories.index') }}" style="margin-left: 10px; color: #666;">Cancel</a>
    </form>
</div>
@endsection