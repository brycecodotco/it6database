@extends('layouts.app')

@section('content')
<!-- TOP CARD: Stock In Form -->
<div class="card card-dakki mx-auto" style="max-width: 900px;">
    <div class="card-header">PROCESS MULTIPLE STOCK IN</div>
    <div class="card-body">
        <form action="{{ route('stock-in.store') }}" method="POST" id="stockInForm">
            @csrf
            
            <div class="mb-3">
                <select name="branch_id" class="form-select" required>
                    <option value="" disabled selected>-- Select Receiving Branch --</option>
                    @foreach($branches as $branch) 
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option> 
                    @endforeach
                </select>
            </div>

            <!-- Item Selector UI -->
            <div class="row g-2 mb-3 bg-light p-3 border rounded">
                <div class="col-md-7">
                    <select id="productSelect" class="form-select">
                        <option value="" disabled selected>-- Select Product --</option>
                        @foreach($products as $product) 
                            <option value="{{ $product->id }}" data-name="{{ $product->name }}">
                                {{ $product->name }} ({{ $product->category ?? 'Uncategorized' }})
                            </option> 
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" id="qtyInput" class="form-control" placeholder="Qty" min="1">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-secondary w-100" onclick="addItem()">Add to List</button>
                </div>
            </div>

            <!-- Dynamic Table showing items to be submitted -->
            <table class="table table-sm table-bordered mb-4" id="itemsTable">
                <thead class="table-light"><tr><th>Product Name</th><th>Quantity</th><th>Action</th></tr></thead>
                <tbody>
                    <!-- JS will inject rows here -->
                </tbody>
            </table>

            <button type="submit" class="btn btn-dakki w-100 py-2">SUBMIT STOCK IN</button>
        </form>
    </div>
</div>

<!-- BOTTOM CARD: Stock In History -->
<div class="card card-dakki mx-auto mt-4" style="max-width: 900px;">
    <div class="card-header text-dakki-blue border-bottom">Stock In History</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Transaction ID</th><th>Branch</th><th>Date</th><th>Products</th></tr>
                </thead>
                <tbody>
                    @forelse($stockIns as $log)
                    <tr>
                        <td>#{{ str_pad($log->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $log->branch->name ?? 'N/A' }}</td>
                        <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                        <td>
                            <!-- Trigger Modal Button -->
                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalStockIn{{ $log->id }}">
                                View {{ $log->items->count() }} Items
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- MODALS MUST BE PLACED OUTSIDE THE TABLE TAG -->
        @foreach($stockIns as $log)
        <div class="modal fade" id="modalStockIn{{ $log->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-dakki-blue text-white">
                        <h5 class="modal-title">Items for Transaction #{{ str_pad($log->id, 5, '0', STR_PAD_LEFT) }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-sm">
                            <thead><tr><th>Product Name</th><th>Quantity Stocked</th></tr></thead>
                            <tbody>
                                @foreach($log->items as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Unknown Item' }}</td>
                                    <td class="text-success fw-bold">+{{ $item->quantity }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        <!-- END MODALS -->

    </div>
</div>

<!-- JavaScript to handle dynamic form array -->
<script>
    let itemIndex = 0;
    function addItem() {
        let select = document.getElementById('productSelect');
        let qty = document.getElementById('qtyInput').value;
        if(select.selectedIndex === 0 || !qty || qty <= 0) { alert("Please select a product and valid quantity."); return; }
        
        let id = select.value;
        let name = select.options[select.selectedIndex].getAttribute('data-name');
        
        let tbody = document.querySelector('#itemsTable tbody');
        let tr = document.createElement('tr');
        
        tr.innerHTML = `
            <td>
                ${name}
                <input type="hidden" name="items[${itemIndex}][id]" value="${id}">
            </td>
            <td>
                ${qty}
                <input type="hidden" name="items[${itemIndex}][qty]" value="${qty}">
            </td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">Remove</button></td>
        `;
        tbody.appendChild(tr);
        itemIndex++;
        
        // Reset inputs
        select.selectedIndex = 0;
        document.getElementById('qtyInput').value = '';
    }
</script>
@endsection