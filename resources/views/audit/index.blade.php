@extends('layouts.app')

@section('content')

<!-- BOTTOM CARD: Audit Logs Database -->
<div class="card card-dakki mx-auto mt-4" style="max-width: 900px;">
    <div class="card-header text-dakki-blue border-bottom" style="text-transform: none; font-size: 1.1rem; padding-bottom: 15px;">
        Manual Inventory Adjustments Log
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Log ID</th>
                        <th>Date & Time</th>
                        <th>SKU ID</th>
                        <th>Branch</th>
                        <th>Old Stock</th>
                        <th>New Stock</th>
                        <th class="text-end pe-3">Adjustment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            // Calculate the difference for UI display
                            $difference = $log->New_StockLevel - $log->Old_StockLevel;
                        @endphp
                    <tr>
                        <td class="ps-3 text-muted">#{{ str_pad($log->Log_ID, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ \Carbon\Carbon::parse($log->ChangeDate)->format('M d, Y h:i A') }}</td>
                        <td class="fw-bold"><span class="badge bg-secondary">{{ $log->SKU_ID }}</span></td>
                        <td>{{ $log->BranchName }}</td>
                        
                        <td class="text-muted">{{ $log->Old_StockLevel }}</td>
                        <td class="fw-bold text-dark">{{ $log->New_StockLevel }}</td>
                        
                        <!-- Show Difference in Red/Green -->
                        <td class="text-end pe-3 fw-bold {{ $difference > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $difference > 0 ? '+' : '' }}{{ $difference }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            No manual inventory adjustments have been recorded yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination Links -->
    @if($logs->hasPages())
    <div class="card-footer bg-white border-top-0 d-flex justify-content-center pt-3 pb-2">
        {{ $logs->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection