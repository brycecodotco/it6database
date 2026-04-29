@extends('layout')

@section('content')
    <div class="card">
        <div class="card-header">Add New Branch</div>
        <form action="{{ route('branches.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <input type="text" name="branch_name" placeholder="Branch Name" required>
                <input type="text" name="location" placeholder="Location" required>
            </div>
            <button type="submit" class="btn-submit" style="background: margin-top: 15px;">Save Branch</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">Registered Branches</div>
        <table>
            <thead>
                <tr>
                    <th>Branch Name</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($branches as $branch)
                    <tr>
                        <td>{{ $branch->branch_name }}</td>
                        <td>{{ $branch->location }}</td>
                        <td style="display: flex; gap: 10px;">
                            <a href="{{ route('branches.edit', $branch->branch_id) }}" class="btn-small"
                                style="background: #ffc107; text-decoration: none; color: black; padding: 2px 8px; border-radius: 4px;">Edit</a>

                            <form action="{{ route('branches.destroy', $branch->branch_id) }}" method="POST"
                                onsubmit="return confirm('Delete this branch?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-small"
                                    style="background: #dc3545; color: white; border: none; padding: 2px 8px; border-radius: 4px; cursor: pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection