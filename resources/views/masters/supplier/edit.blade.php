@extends('layouts.app')
@section('content')
<div class="px-3">
                <div class="dashborad   d-flex">
                    <div class="  dashborad-title">
                
                
                        <h1 class="dashboard-heading">Edit Supplier</h1>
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
                    <form action="{{ url('snp/supplier/' . $user->id) }}" method="POST"> 
                        @csrf
                        @method('PUT')
                    <div class="bg-white p-4 rounded shadow-sm mt-3">
                        <div class="row row-cols-1 row-cols-md-4 g-3">
                            <div class="col">
                                <label class=""><strong>Supplier ID</strong></label>
                                <input type="text" class="form-control mt-3" value="{{$user->supplier_id}}" name="supplier_id"  required>
                            </div> 
                            <div class="col">
                                <label class=""><strong>Name</strong></label>
                                <input type="text" class="form-control mt-3"  value="{{$user->name}}" name="name"  required>
                            </div>   
                                                   
                            <div class="col">
                                <label class=""><strong>Mobile</strong></label>
                                <input type="number" class="form-control mt-3"  value="{{$user->mobile}}" name="mobile"  >
                            </div>   
                            <div class="col">
                            <label class=""><strong>Email</strong></label>
                                <input type="email" class="form-control mt-3"  value="{{$user->email}}" name="email"  >
                            </div>   
                            <div class="col">
                                <label class=""><strong>Password</strong></label>
                                <input type="text" class="form-control mt-3" name="password">
                            </div>   
                            <div class="col">
                                <label class=""><strong>Roles</strong></label>
                                <select class="form-control mt-3" name="role_id">
                                    <option valjue=""> Select Role </option>
                                    @foreach($roles as $role)
                                    <option 
                                    value="{{ $role->id }}"
                                    {{ ($role->id==$user->role_id) ? 'selected' : '' }}
                                    >{{ $role->name }}
                                </option>
                                    @endforeach
                                </select>
                            </div>   

                            

                            
                        </div>
                
                        <!-- Add Anganwadi Button -->
                        <div class="mt-4">
                        <div class="d-flex gap-2">
                                <button  type="submit" class="btn btn-primary">Update</button>
                               
                            </div>
                        </div>
                    </div>
</form>
                
                    
                </div>

                @endsection