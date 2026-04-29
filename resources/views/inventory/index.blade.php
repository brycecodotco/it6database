@extends('layout')

@section('content')
    <div class="card">
        <div class="card-header">Assign Stock to Branch</div>
        <form action="{{ route('inventory.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <select name="SKU_ID" required>
                    <option value="" disabled selected>-- Select Product --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->SKU_ID }}">{{ $product->ProductName }} ({{ $product->SKU_ID }})</option>
                    @endforeach
                </select>

                <select name="BranchName" required>
                    <option value="" disabled selected>-- Select Branch --</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->branch_name }}">{{ $branch->branch_name }}</option>
                    @endforeach
                </select>

                <input type="number" name="StockLevel" placeholder="Initial Stock Qty" required>
            </div>
            <button type="submit" class="btn-submit">Add Stock Record</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">Current Inventory Levels</div>
        <table>
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Current Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventories as $inv)
                    <tr>
                        <td>{{ $inv->BranchName }}</td>
                        <td><strong>{{ $inv->SKU_ID }}</strong></td>
                        <td>{{ $inv->product->ProductName ?? 'Unknown' }}</td>

                        <td>
                            <form action="{{ route('inventory.update', $inv->Inv_ID) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="number" name="StockLevel" value="{{ $inv->StockLevel }}"
                                    style="width: 100px; padding: 5px;" required>
                        </td>
                        <td><button type="submit" class="btn-small">Update</button></td>
                        </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection