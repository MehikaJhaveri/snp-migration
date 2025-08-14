@extends('layouts.app')
@section('content')
<div class="px-3">
                <div class="dashborad   d-flex">
                    <div class="  dashborad-title">
                
                
                        <h1 class="dashboard-heading">Add Activity</h1>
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
                    <form action="{{ route('activity.store') }}" method="POST"> 
                        @csrf
                    <div class="bg-white p-4 rounded shadow-sm mt-3">
                        <div class="row row-cols-1 row-cols-md-4 g-3">
                           <div class="col-md-6">
                           <div class="col">
                                <label class=""><strong>Activity Name</strong></label>
                                <input type="text" class="form-control mt-3" name="activity_name" Placeholder="Activity Name" required>
                            </div> 

                           </div>
                             

                            <div class="col-md-6">

                            <div class="col">
                            <label class=""><strong>Description</strong></label>
                                <textarea class="form-control mt-3" name="description"></textarea>
                            </div>  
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