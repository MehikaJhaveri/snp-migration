@extends('layouts.app')
@section('content')
<div class="px-3">
                <div class="dashborad   d-flex">
                    <div class="  dashborad-title">
                
                
                        <h1 class="dashboard-heading">Add District</h1>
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
                    <form action="{{ route('district.store') }}" method="POST"> 
                        @csrf
                    <div class="bg-white p-4 rounded shadow-sm mt-3">
                        <div class="row row-cols-1 row-cols-md-4 g-3">
                        <div class="col-md-4">
                           <div class="col">
                                <select class="form-select" name="state_id" required>
                                   <option value="">Select State </option>   
                                    @foreach($states as $states)
                                        <option value="{{ $states->id }}">{{ $states->state_name }} </option>                                        
                                    @endforeach                               
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="col">
                                <input type="number" class="form-control" name="district_code" Placeholder="District Code" required>
                            </div>  
                        </div>


                        <div class="col-md-4">
                        <div class="col">
                                <input type="text" class="form-control" name="district_name" Placeholder="District Name" required>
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

                
<script>
            $(document).ready(function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-center-center",
                    "timeOut": "8000"
                };    
            });
    </script>
    <script>

$(document).ready(function() {
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif

    @if(session('info'))
        toastr.info("{{ session('info') }}");
    @endif

    @if(session('warning'))
        toastr.warning("{{ session('warning') }}");
    @endif

    
});
</script>