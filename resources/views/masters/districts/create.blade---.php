@extends('layouts.app')
@section('content')
<div class="px-3">
                <div class="dashborad   d-flex">
                    <div class="  dashborad-title">
                
                
                        <h1 class="dashboard-heading">Beneficiary Management</h1>
                        <p class="mb-0">User login as a Super Administrator</p>
                    </div>
                </div></div>
<div class="container-fluid px-5 py-4">
                  
                
                    <!-- Form Card -->
                    <div class="bg-white p-4 rounded shadow-sm mt-3">
                        <div class="row row-cols-1 row-cols-md-4 g-3">
                            <div class="col">
                                <input type="text" class="form-control" value="Organization Name*">
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" value="Contact Person Name*">
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" value="Contact Person Name (Hindi)*">
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" value="Contact Person Name (Marathi)*">
                            </div>
                
                            <div class="col">
                                <input type="text" class="form-control" value="Address*">
                            </div>
                            <div class="col">
                                <select class="form-select">
                                    <option selected="">Select Supplier Type</option>
                                </select>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" value="PIN Code*">
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" value="PAN No.*">
                            </div>
                
                            <div class="col">
                                <input type="text" class="form-control" value="GST No.*">
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" value="Mobile No.*">
                            </div>
                            <div class="col">
                                <input type="email" class="form-control" value="Email ID*">
                            </div>
                            <div class="col d-flex align-items-center gap-2">
                                <div>
                                    <input type="radio" name="status" id="disable" class="form-check-input">
                                    <label for="disable" class="form-check-label">Disable</label>
                                </div>
                                <div>
                                    <input type="radio" name="status" id="enable" class="form-check-input" checked="">
                                    <label for="enable" class="form-check-label">Enable</label>
                                </div>
                            </div>
                        </div>
                
                        <!-- Add Anganwadi Button -->
                        <div class="mt-4">
                            <button class="btn btn-success">
                                <i class="fas fa-plus-circle me-1"></i> Supplier Anganwadi
                            </button>
                        </div>
                    </div>
                
                    <!-- Select Dropdown Section -->
                    <div class="bg-white p-4 rounded shadow-sm mt-4">
                        <div class="row row-cols-1 row-cols-md-4 g-3 mb-3">
                            <div class="col">
                                <select class="form-select">
                                    <option>Select District</option>
                                
                                    <option>Hardoi</option>
                                    <option>Raebareli</option>        <option>Sitapur</option>                                  
                                </select>
                            </div>
                            <div class="col">
                                <select class="form-select">
                                    <option>Select Project</option>
                                    <option>Smart City</option>
                                    <option>Clean Water Initiative</option>
                                    <option>Digital Village</option>
                                  
                                </select>
                            </div>
                            <div class="col">
                                <select class="form-select">
                                    <option>Select Sector</option>
                                    <option>Sector 1</option>
                                    <option>Sector 2</option>         <option>Sector 3</option>
                                </select>
                            </div>
                            <div class="col">
                                <select class="form-select">
                                    <option>Select AWC</option>
                                    <option>AWC-001 - Aliganj</option>
                                    <option>AWC-002 - Gomti Nagar</option>
                                    <option>AWC-003 - Indira Nagar</option>
                                </select>
                            </div>
                        </div>
                
                        <!-- Buttons -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2">
                                <button class="btn btn-primary">Save</button>
                                <button class="btn btn-warning text-white">Reset</button>
                            </div>
                            <button class="btn btn-danger"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>

                @endsection