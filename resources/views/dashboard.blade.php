@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <h2>System Dashboard</h2>
    </div>

    <!-- Using the View File (v_Daily_Sales_Summary) -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Daily Sales Summary</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Branch</th>
                            <th>Volume</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesSummary as $sale)
                        <tr>
                            <td>{{ $sale->sale_date }}</td>
                            <td>{{ $sale->branch_name }}</td>
                            <td>{{ $sale->total_sales_volume }} txns</td>
                            <td>₱{{ number_format($sale->total_revenue, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">No sales data available.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Using the View File (v_Low_Stock_Alerts) -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Low Stock Alerts (< 50)</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Item Name</th>
                            <th>Branch</th>
                            <th class="text-danger">Stock Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockAlerts as $alert)
                        <tr>
                            <td>{{ $alert->SKU }}</td>
                            <td>{{ $alert->Item_Name }}</td>
                            <td>{{ $alert->Branch_Name }}</td>
                            <td class="text-danger fw-bold">{{ $alert->StockLevel }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-success">Inventory levels look good!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection