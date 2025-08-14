@extends('layouts.app')
@section('content')
<div class="px-3">
                <div class="dashborad d-flex">
                    <div class="dashborad-title"> 
                        <h1 class="dashboard-heading">Edit Permission </h1>
                        <p class="mb-0">User login as a Super Administrator</p>
                    </div>
                </div>
</div>
<div class="container-fluid px-5 py-4">                  
                    @if ($errors->any())
                        <div>
                            <script>toastr.error("{{ $errors->first() }}");</script>
                        </div>
                    @endif
                    <!-- Form Card -->
                    <form action="{{ url('snp/roles/'. $role->id) }}" method="POST"> 
                        @csrf
                        @method('PUT')
                    <div class="bg-white p-4 rounded shadow-sm mt-3">
                       
                        <div class="row row-cols-1 row-cols-md-4 g-3">
                        <div class="col-md-12">
                                <div class="col">
                                    <label class=""><strong>Role Name</strong></label>
                                    <input type="text" class="form-control mt-3" value="{{ $role->name }}" name="name" required>
                                </div>             
                            </div>
                        </div>                       
                        <div class="mt-4">
                        <div class="d-flex gap-2">
                                <button  type="submit" class="btn btn-primary">Update</button>                                
                            </div>
                        </div>
                    </div>
</form>
                
                    
                </div>

                @endsection