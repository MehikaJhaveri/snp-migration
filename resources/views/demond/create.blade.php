@extends('layouts.app')
@section('content')
    <div class="container-fluid px-0">
        <!-- Page Header -->
        <div class="px-3">
            <div class="dashborad   d-flex">
                <div class="  dashborad-title">
                    <h1 class="dashboard-heading">Add Demand</h1>
                    <p class="mb-0">User login as a Super Administrator</p>
                </div>
            </div>
        </div>


        <!-- Main Content -->
        <div class="container-fluid   d-flex justify-content-center px-3 px-lg-4 py-4">
            @if ($errors->any())
                <div>
                    <script>
                        toastr.error("{{ $errors->first() }}");
                    </script>
                </div>
            @endif

            <!-- Form Card -->
            <div class="card border-0 shadow-sm mx-auto" style="max-width: 70%; background-color: #fbfbfb;
    ">
                <div class="card-body p-4">
                    <form action="{{ url('snp/demands') }}" id="demandForm" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Date Range Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">
                                    Date Range
                                </h4>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">From Date</label>
                                    <input type="text" class="form-control datepicker" name="from_date" id="from_date"
                                        autocomplete="off">
                                    <span class="text-danger error-message small" id="error-from_date"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">To Date</label>
                                    <input type="text" class="form-control datepicker" name="to_date" id="to_date"
                                        autocomplete="off">
                                    <span class="text-danger error-message small" id="error-to_date"></span>
                                </div>
                            </div>
                        </div>

                        <!-- FCI Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">
                                    FCI Details
                                </h4>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">FCI Office for FRE</label>
                                    <select class="form-control select2 py-2 px-3" name="fci_id"
                                        style="padding-top: 0.5rem; padding-bottom: 0.5rem;">
                                        <option value="">Select FCI</option>
                                        @foreach ($fci as $district)
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger error-message small" id="error-fci_id"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Upload Authorization</label>
                                    <input type="file" class="form-control" name="fci_docs">
                                    <span class="text-danger error-message small" id="error-fci_docs"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Quantity of FR</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="quantity" name="quantity"
                                            placeholder="Enter quantity">
                                        <select class="form-select" name="quantity_unit" style="max-width: 100px;">
                                            <option value="">Unit</option>
                                            @foreach ($unit as $value)
                                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                            @endforeach
                                            {{-- <option value="kg">kg</option>
                                            <option value="g">g</option>
                                            <option value="packets">packets</option> --}}
                                        </select>
                                    </div>
                                    <span class="text-danger error-message small" id="error-quantity"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Supply Details Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">
                                    Supply Details
                                </h4>
                            </div>

                            <!-- Quantity of FR Field -->

                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Supplier/Vendor List</label>
                                    <select class="form-control select2" name="supplier_id">
                                        @foreach ($supplier as $district)
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger error-message small" id="error-supplier_id"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Upload Authorization</label>
                                    <input type="file" class="form-control" name="supplier_docs">
                                    <span class="text-danger error-message small" id="error-supplier_docs"></span>
                                </div>
                            </div>
                        </div>

                        {{-- <!-- Program Details Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">
                                    Requirement Details
                                </h4>
                            </div>

                            <!-- HCM Field -->
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">HCM (Hot cooked meal)</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="hcm_number"
                                            placeholder="Enter HCM number">
                                        <select class="form-select" name="hcm_unit" style="max-width: 100px;">
                                            <option value="">Unit</option>
                                            <option value="meals">kg</option>
                                            <option value="plates">Packet</option>
                                            <option value="servings">Metric ton</option>
                                        </select>
                                    </div>
                                    <span class="text-danger error-message small" id="error-hcm_number"></span>
                                </div>
                            </div>

                            <!-- THR Field -->
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">THR (Take home ration)</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="thr_number" name="thr_number"
                                            placeholder="Enter THR number">
                                        <select class="form-select" name="thr_unit" style="max-width: 100px;">
                                            <option value="">Unit</option>
                                            <option value="packets">packets</option>
                                            <option value="kg">kg</option>
                                            <option value="boxes">boxes</option>
                                        </select>
                                    </div>
                                    <span class="text-danger error-message small" id="error-thr_number"></span>
                                </div>
                            </div>
                        </div> --}}

                        <!-- Distribution Details Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">
                                    Distribution Details
                                </h4>
                            </div>
                            <div class="col-12 col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">DSWO (District Social Welfare)</label>
                                    <select class="form-control select2" id="selected_districts"
                                        name="selected_districts[]" multiple="multiple">
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}">{{ $district->district_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger error-message small" id="error-selected_districts"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Project/CDPO</label>
                                    <select class="form-control select2" name="CDPO[]" id="block_name"
                                        multiple="multiple">
                                        <option value="">Select Project/CDPO</option>
                                    </select>
                                    <span class="text-danger error-message small" id="error-CDPO"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Supervisor</label>
                                    <select class="form-control select2" id="supervisor_id" name="supervisor_id[]"
                                        multiple="multiple">
                                    </select>
                                    <span class="text-danger error-message small" id="error-supervisor_id"></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div id="awcDetailsContainer">
                                    <!-- AWC blocks dynamically inserted here -->
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3">
                                    <button type="reset" class="btn btn-outline-secondary px-4">
                                        <i class="fas fa-redo me-2"></i>Reset
                                    </button>
                                    <button type="button" id="generateDemandBtn" class="btn btn-success px-4">
                                        <i class="fas fa-plus-circle me-2"></i>Generate Demand
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-label {
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .select2-container--default .select2-selection--multiple {
            min-height: 38px;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }

        .error-message {
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: block;
        }



        @media (max-width: 1200px) {}

        @media (max-width: 768px) {}
    </style>

    <script>
        $(document).ready(function() {
            const units = @json($unit);

            $(document).on('click', '.delete-row', function() {

                $(this).closest('tr').remove();
            });

            function generateUnitOptions() {
                let options = `<option value="">Unit</option>`;
                units.forEach(unit => {
                    const isSelected = unit.name.toLowerCase() === 'packets' ? 'selected' : '';
                    options += `<option value="${unit.id}" ${isSelected}>${unit.name}</option>`;
                });
                return options;
            }

            // Initialize date pickers
            $('.datepicker').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                todayHighlight: true
            });

            // Initialize select2
            $('.select2').select2({
                placeholder: "Select options",
                allowClear: true,
                width: '100%'
            });

            // District change handler
            $('#selected_districts').on('change', function() {
                let selectedDistrictIds = $(this).val();
                if (selectedDistrictIds.length === 0) {
                    $('#block_name').empty().append('<option value="">Select Project/CDPO</option>');
                    $('#block_name').trigger('change');
                    return;
                }

                $.ajax({
                    url: "{{ route('get.block') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        district_ids: selectedDistrictIds
                    },
                    beforeSend: function() {
                        $('#block_name').prop('disabled', true);
                    },
                    success: function(response) {
                        let $blockSelect = $('#block_name');
                        $blockSelect.empty().prop('disabled', false);
                        $blockSelect.append(
                            '<option value="" disabled>Select Project/CDPO</option>');

                        response.forEach(function(block) {
                            $blockSelect.append('<option selected value="' + block.id +
                                '">' +
                                block.block_name + '</option>');
                        });
                        $blockSelect.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        toastr.error("Error loading blocks: " + error);
                        $('#block_name').prop('disabled', false);
                    }
                });
            });

            // Block change handler
            $('#block_name').on('change', function() {
                let selectedBlockIds = $(this).val();
                if (selectedBlockIds.length === 0) {
                    $('#supervisor_id').empty();
                    $('#supervisor_id').trigger('change');
                    return;
                }

                $.ajax({
                    url: "{{ route('get.supervisor') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        blocks_ids: selectedBlockIds
                    },
                    beforeSend: function() {
                        $('#supervisor_id').prop('disabled', true);
                    },
                    success: function(response) {
                        let $supervisorSelect = $('#supervisor_id');
                        $supervisorSelect.empty().prop('disabled', false);
                        $supervisorSelect.append(
                            '<option  value="">Select Supervisor</option>');

                        response.forEach(function(supervisor) {
                            $supervisorSelect.append('<option selected value="' +
                                supervisor.id +
                                '">' + supervisor.name + '</option>');
                        });
                        $supervisorSelect.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        toastr.error("Error loading supervisors: " + error);
                        $('#supervisor_id').prop('disabled', false);
                    }
                });
            });

            $('#supervisor_id').on('change', function() {
                let selectedSupervisors = $(this).val();
                if (selectedSupervisors.length === 0) {
                    $('#awcDetailsContainer').empty();
                    return;
                }

                $.ajax({
                    url: "{{ route('get.awc') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        supervisors: selectedSupervisors
                    },
                    beforeSend: function() {
                        $('#awcDetailsContainer').html('<p>Loading AWC list...</p>');
                    },
                    success: function(response) {
                        let $container = $('#awcDetailsContainer');
                        $container.empty();

                        // Add table headers only once
                        let tableHeader = `
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>AWC Name</th>
                                                        <th>Hot cooked meal</th>
                                                        <th>Take home ration</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="awcTableBody"></tbody>
                                            </table>
                                        `;

                        // Inject the whole table into the container

                        $container.html(tableHeader);
                        // Then loop and append rows
                        response.forEach(function(awc, index) {
                            let row = `
                                <tr>
                                    <td>
                                        ${awc.center_name}
                                        <input type="hidden" name="awc_ids[]" value="${awc.id}">
                                    </td>

                                    <td>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="hcm_numbers[]" placeholder="HCM">
                                            <select class="form-select" name="hcm_units[]" style="max-width: 100px;">
                                                  ${generateUnitOptions()}
                                            </select>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="thr_numbers[]" placeholder="THR">
                                            <select class="form-select" name="thr_units[]" style="max-width: 100px;">
                                                  ${generateUnitOptions()}
                                            </select>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm delete-row">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;

                            $('#awcTableBody').append(row);




                        });
                    },
                    error: function(xhr, status, error) {
                        toastr.error("Error loading AWC data: " + error);
                    }
                });
            });


            // Generate Demand Button Handler
            $('#generateDemandBtn').click(function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Confirm Demand Generation',
                    text: "You are about to generate a Demand ID for the selected parameters. Please verify all information before proceeding.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, Generate Demand',
                    cancelButtonText: 'Review Details',
                    width: '600px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#demandForm').submit();
                    }
                });
            });

            // Form Submission Handler
            $('#demandForm').on('submit', function(e) {
                e.preventDefault();

                let form = $('#demandForm')[0];
                let formData = new FormData(form);

                // Clear previous errors
                $('.error-message').text('');

                $.ajax({
                    url: "{{ url('snp/demands') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#generateDemandBtn').prop('disabled', true).html(
                            '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processing...'
                        );
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Demand generated successfully',
                            showConfirmButton: false,
                            timer: 2000
                        }).then(() => {
                            window.location.href = "{{ route('demands.index') }}";
                        });
                    },
                    error: function(xhr) {
                        $('#generateDemandBtn').prop('disabled', false).html(
                            '<i class="fas fa-plus-circle me-2"></i>Generate Demand');
                        let response = xhr.responseJSON;
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function(key, messages) {
                                $('#error-' + key).text(messages[0]);
                            });
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: response.message
                            });

                        } else {
                            toastr.error("An unexpected error occurred. Please try again.");
                        }
                    }
                });
            });
        });
    </script>
@endsection
