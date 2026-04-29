@extends('layout')

@section('content')

    <div class="card">
        <div class="card-header">Stock Change Audit Logs</div>
        <p style="color: #666; margin-bottom: 15px; font-size: 14px;">
        </p>

        <table>
            <thead>
                <tr>
                    <th>Date / Time</th>
                    <th>Branch</th>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Old Stock</th>
                    <th>New Stock</th>
                    <th>Difference</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->ChangeDate }}</td>
                        <td>{{ $log->BranchName }}</td>
                        <td><strong>{{ $log->SKU_ID }}</strong></td>
                        <td>{{ $log->product->ProductName ?? 'Unknown' }}</td>
                        <td>{{ $log->Old_StockLevel }}</td>
                        <td>{{ $log->New_StockLevel }}</td>
                        <td>
                            @php $diff = $log->New_StockLevel - $log->Old_StockLevel; @endphp
                            @if($diff > 0)
                                <span style="color: green; font-weight: bold;"><i class="fa-solid fa-arrow-up"></i> +{{ $diff }}</span>
                            @else
                                <span style="color: red; font-weight: bold;"><i class="fa-solid fa-arrow-down"></i> {{ $diff }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #999;">No stock changes recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection