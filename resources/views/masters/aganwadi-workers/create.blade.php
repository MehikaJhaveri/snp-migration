@extends('layouts.app')
@section('content')
<div class="px-3">
                <div class="dashborad   d-flex">
                    <div class="  dashborad-title">
                
                
                        <h1 class="dashboard-heading">Add Anganwadi Workers</h1>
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
                    <form action="{{ route('anganwadi.store') }}" method="POST"> 
                        @csrf
                    <div class="bg-white p-4 rounded shadow-sm mt-3">
                        <div class="row row-cols-1 row-cols-md-4 g-3">
                       
                            <div class="col">
                                <label class=""><strong>Name</strong></label>
                                <input type="text" class="form-control mt-3" name="name" Placeholder="Name" required>
                            </div>   
                            <div class="col">
                            <label class=""><strong>Husband Name</strong></label>
                                <input type="text" class="form-control mt-3" name="husband_name" Placeholder="Husband Name" required>
                            </div>    
                            <div class="col">
                                <label class=""><strong>Date of Birth</strong></label>
                                <input type="date" class="form-control mt-3" name="dob" Placeholder="Date Of birth" required>
                            </div>                         
                            <div class="col">
                                <label class=""><strong>Mobile</strong></label>
                                <input type="number" class="form-control mt-3" name="mobile" Placeholder="Mobile" required>
                            </div>   
                            <div class="col">
                            <label class=""><strong>Email</strong></label>
                                <input type="email" class="form-control mt-3" name="email" Placeholder="Email" required>
                            </div>   
                            <div class="col">
                                <label class=""><strong>Age</strong></label>
                                <input type="number" class="form-control mt-3" name="age" Placeholder="Age" required>
                            </div>   
                            <div class="col">
                            <label class=""><strong>Since Working</strong></label>
                                <input type="date" class="form-control mt-3" name="since_working" Placeholder="Since Working" required>
                            </div>   

                            <div class="col">
                            <label class=""><strong>Address</strong></label>
                                <textarea class="form-control mt-3" name="address"></textarea>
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