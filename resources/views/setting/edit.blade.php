@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="dashborad-title">
                <h1 class="dashboard-heading">Edit Site Identity</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>
    <div class="container-fluid px-5 py-4">


        <form action="{{ route('setting.update', $address->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="bg-white p-4 rounded shadow-sm mt-3">
                <div class="row row-cols-1 row-cols-md-4 g-3">                    

                    <div class="col">
                        <label><strong>Site Address</strong></label>
                        <input type="text" class="form-control mt-3" name="address" value="{{ $address->address }}">
                    </div>

                    <div class="col">
                        <label><strong>Site Header Name</strong></label>
                        <textarea class="form-control mt-3" name="header_name">{{ $address->header_name }}</textarea>
                    </div>  

                    <div class="col">
                         <label for="sitelogo">Logo</label>
                        <input type="file" name="sitelogo" class="form-control">

                        @if($address->sitelogo)
                            <div class="mt-2">   
                                <img src="{{ asset('storage/' . $address->sitelogo) }}" alt="Site Logo" style="width:120px; border: solid 1px #000000; background-color: #191970;"/>                             
                            </div>
                        @endif
                    </div>    

                    <div class="col">
                        <label for="loginsitelogo">Login Page Logo</label>
                        <input type="file" name="loginsitelogo" class="form-control">

                        @if($address->loginsitelogo)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $address->loginsitelogo) }}" alt="Login Logo" style="width:120px; border: solid 1px #000000; background-color: #191970;" />
                            </div>
                        @endif
                    </div>              

                    <div class="col">
                        <label><strong>Status</strong></label>
                        <select class="form-control" name="status">
                            <option value="">Select Status</option>
                            <option value="active" {{ $address->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $address->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('setting.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        $(document).ready(function() {
           

        });
    </script>
@endsection
