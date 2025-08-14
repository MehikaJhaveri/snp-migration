@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Add New Block</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('block.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label><strong>District</strong></label>
                    <select name="dst_id" class="form-control" required>
                        <option value="">Select District</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->id }}">{{ $district->district_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label><strong>Block Code</strong></label>
                    <input type="text" name="block_code" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label><strong>Block Name</strong></label>
                    <input type="text" name="block_name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label><strong>Status</strong></label>
                    <select name="status" class="form-control" required>
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Save Block</button>
                <a href="{{ route('block.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
