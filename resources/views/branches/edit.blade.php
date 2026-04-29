@extends('layout')

@section('content')
    <div class="container" style="margin-top: 20px;">
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-code-branch"></i> Edit Branch: {{ $branch->branch_name }}
            </div>

            <form action="{{ route('branches.update', $branch->branch_id) }}" method="POST" style="padding: 20px;">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div style="flex: 1;">
                        <label
                            style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 12px; color: #666;">BRANCH
                            NAME</label>
                        <input type="text" name="branch_name" value="{{ $branch->branch_name }}" required
                            style="width: 100%;">
                    </div>

                    <div style="flex: 1;">
                        <label
                            style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 12px; color: #666;">LOCATION</label>
                        <input type="text" name="location" value="{{ $branch->location }}" required style="width: 100%;">
                    </div>
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px; align-items: center;">
                    <button type="submit" class="btn-submit" style="background: #28a745;">
                        Save Changes
                    </button>
                    <a href="{{ route('branches.index') }}" class="btn-cancel" style="display: inline-block; 
                        text-decoration: none; 
                        color: #dc3545; 
                        border: 1px solid #dc3545; 
                        padding: 10px 20px; 
                        border-radius: 5px; 
                        font-size: 14px; 
                        transition: all 0.3s;">
                        <i class="fa-solid fa-arrow-left"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection