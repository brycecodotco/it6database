@extends('layouts.app')

@section('content')
    <div class="card card-dakki mx-auto" style="max-width: 900px;">
        <div class="card-header">MANAGE BRANCHES</div>
        <div class="card-body">
            <form action="{{ route('branches.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><input type="text" name="name" class="form-control"
                            placeholder="Branch Name (e.g. Main)" required></div>
                    <div class="col-md-6"><input type="text" name="location" class="form-control" placeholder="Full Address"
                            required></div>
                </div>
                <button type="submit" class="btn btn-dakki w-100 py-2">ADD BRANCH</button>
            </form>
        </div>
    </div>

    <!-- BOTTOM CARD: Branches Database -->
    <div class="card card-dakki mx-auto mt-4" style="max-width: 900px;">
        <div class="card-header text-dakki-blue border-bottom">Branches Database</div>
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Branch Name</th>
                        <th>Location</th>
                        <th style="width:150px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td>{{ $branch->id }}</td>
                            <td>{{ $branch->name }}</td>
                            <td>{{ $branch->location }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#editBranch{{ $branch->id }}">Edit</button>
                                <form action="{{ route('branches.destroy', $branch->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete this branch?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">No branches found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- EDIT MODALS -->
            @foreach($branches as $branch)
                <div class="modal fade" id="editBranch{{ $branch->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('branches.update', $branch->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header bg-dakki-blue text-white">
                                    <h5 class="modal-title">Edit Branch</h5>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-2"><label>Branch Name</label><input type="text" name="name"
                                            class="form-control" value="{{ $branch->name }}" required></div>
                                    <div class="mb-2"><label>Location</label><input type="text" name="location"
                                            class="form-control" value="{{ $branch->location }}" required></div>
                                </div>
                                <div class="modal-footer"><button type="submit" class="btn btn-dakki w-100">Save</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection