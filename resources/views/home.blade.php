@extends('layout')

@section('content')
    <div style="text-align: center; margin-top: 50px;">
        <h2>Welcome to the Inventory Management System</h2>
        <p>Please select a module from the navigation menu above to get started.</p>
        
        <div style="margin-top: 30px;">
            <a href="{{ route('products.index') }}" style="display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px;">View Products</a>
            <a href="{{ route('inventory.index') }}" style="display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin: 10px;">Manage Inventory</a>
            <a href="{{ route('branches.index') }}" style="display: inline-block; padding: 10px 20px; background: #17a2b8; color: white; text-decoration: none; border-radius: 5px; margin: 10px;">View Branches</a>
            <a href="{{ route('categories.index') }}" style="display: inline-block; padding: 10px 20px; background: #ffc107; color: white; text-decoration: none; border-radius: 5px; margin: 10px;">View Categories</a>
        </div>
    </div>
@endsection