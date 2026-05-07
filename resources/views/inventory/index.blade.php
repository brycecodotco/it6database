@extends('layouts.app')

@section('content')

<!-- TOP CARD: Filters & Summary -->
<div class="card card-dakki mx-auto" style="max-width: 900px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>MASTER INVENTORY OVERVIEW</span>
        
        <!-- BRANCH FILTER DROPDOWN -->
        <form action="{{ route('inventory.index') }}" method="GET" class="d-flex" style="width: 300px;">
            <select name="branch_id" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                <option value="">-- All Branches --</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ $request->branch_id == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
            @if($request->has('branch_id') && $request->branch_id != '')
                <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            @endif
        </form>

    </div>
    <div class="card-body bg-light rounded border m-3 p-3">
        <div class="row text-center">
            <div class="col-md-4 border-end">
                <h6 class="text-muted mb-1">Total Unique Items</h6>
                <h3 class="text-dakki-blue mb-0">{{ $inventory->unique('item_id')->count() }}</h3>
            </div>
            <div class="col-md-4 border-end">
                <h6 class="text-muted mb-1">Total Stock Displayed</h6>
                <h3 class="text-success mb-0">{{ $inventory->sum('quantity') }}</h3>
            </div>
            <div class="col-md-4">
                <h6 class="text-muted mb-1">Low Stock Alerts</h6>
                <h3 class="text-danger mb-0">{{ $inventory->where('quantity', '<', 50)->count() }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- BOTTOM CARD: Inventory Database Table -->
<div class="card card-dakki mx-auto mt-4" style="max-width: 900px;">
    <form action="{{ route('inventory.bulkUpdate') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="card-header text-dakki-blue border-bottom d-flex justify-content-between align-items-center" style="text-transform: none; font-size: 1.1rem; padding-bottom: 15px;">
            <span>Current Stock Levels</span>
            <button type="submit" class="btn btn-sm btn-success fw-bold px-4">Save All Changes</button>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">SKU</th>
                            <th>Product Name</th>
                            <th>Branch</th>
                            <th>Status</th>
                            <th style="width: 120px;">Qty Available</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventory as $inv)
                        <tr>
                            <td class="ps-3"><span class="badge bg-secondary">{{ $inv->product->item_code ?? 'N/A' }}</span></td>
                            <td class="fw-bold">{{ $inv->product->name ?? 'Deleted Product' }}</td>
                            <td>{{ $inv->branch->name ?? 'Deleted Branch' }}</td>
                            
                            <td>
                                @if($inv->quantity <= 0)
                                    <span class="badge bg-danger">Out of Stock</span>
                                @elseif($inv->quantity < 50)
                                    <span class="badge bg-warning text-dark">Low Stock</span>
                                @else
                                    <span class="badge bg-success">In Stock</span>
                                @endif
                            </td>

                            <!-- EDIT QUANTITY INPUT -->
                            <td>
                                <input type="number" name="quantities[{{ $inv->id }}]" value="{{ $inv->quantity }}" class="form-control form-control-sm text-center fw-bold {{ $inv->quantity < 50 ? 'text-danger border-danger' : 'text-success border-success' }}" min="0">
                            </td>

                            <td class="text-end pe-3">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="if(confirm('Are you sure you want to delete this record?')) document.getElementById('delete-form-{{ $inv->id }}').submit();">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                No inventory records found for this branch. Use the Stock In tab to add items.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

@foreach($inventory as $inv)
    <form id="delete-form-{{ $inv->id }}" action="{{ route('inventory.destroy', $inv->id) }}" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endforeach

@endsection