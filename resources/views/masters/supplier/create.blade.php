@extends('layouts.app')
@section('content')
<div class="px-3">
                <div class="dashborad   d-flex">
                    <div class="  dashborad-title">
                
                
                        <h1 class="dashboard-heading">Add Supplier</h1>
                        <p class="mb-0">User login as a Super Administrator</p>
                    </div>
                </div></div>
                 <div class="container-fluid px-5 py-4">
                  
                    @if ($errors->any())
                        <div>            
                            <script>toastr.error("{{ $errors->first() }}");</script>
                        </div>
                    @endif
                    <!-- Form Card -->
                    <form action="{{ url('snp/supplier') }}" method="POST"> 
                        @csrf
                    <div class="bg-white p-4 rounded shadow-sm mt-3">
                        <div class="row row-cols-1 row-cols-md-4 g-3">
                            <div class="col">
                                <label class=""><strong>Supplier ID</strong></label>
                                <input type="text" class="form-control mt-3" name="supplier_id"  required>
                            </div>   
                            <div class="col">
                                <label class=""><strong>Name</strong></label>
                                <input type="text" class="form-control mt-3" name="name"  required>
                            </div>   
                                                   
                            <div class="col">
                                <label class=""><strong>Mobile</strong></label>
                                <input type="number" class="form-control mt-3" name="mobile"  required>
                            </div>   
                            <div class="col">
                            <label class=""><strong>Email</strong></label>
                                <input type="email" class="form-control mt-3" name="email"  required>
                            </div>   
                            <div class="col">
                                <label class=""><strong>Password</strong></label>
                                <input type="text" class="form-control mt-3" name="password"  required>
                            </div>   

                            <div class="col">
                                <label class=""><strong>Roles</strong></label>
                                <select class="form-control mt-3" name="role_id" multiple>
                                    <option valjue=""> Select Role </option>
                                    @foreach($roles as $key=> $role)
                                    <option value="{{ $role }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>   

                            

                            
                        </div>
                
                        <!-- Add Anganwadi Button -->
                        <div class="mt-4">
                        <div class="d-flex gap-2">
                                <button  type="submit" class="btn btn-primary">Save</button>
                                <button type="reset" class="btn btn-warning text-white">Reset</button>
                            </div>
                        </div>
                    </div>
</form>
                
                    
                </div>

                @endsection