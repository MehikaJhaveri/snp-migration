@extends('layouts.app')
@section('content')
    <div class="container-fluid px-0">
        <!-- Page Header -->
        <div class="px-3">
            <div class="dashborad   d-flex">
                <div class="  dashborad-title">
                    <h1 class="dashboard-heading">Update Demand</h1>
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
                    <form action="{{ $mode === 'edit' ? route('demonds.update', $demand->id) : route('demonds.store') }}"
                        id="demandForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if ($mode === 'edit')
                            @method('PUT')
                        @endif

                        <!-- Date Range -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">Date Range</h4>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">From Date</label>
                                <input type="text" class="form-control datepicker" name="from_date" id="from_date"
                                    value="{{ old('from_date', optional($demand)->from_date ? \Carbon\Carbon::parse($demand->from_date)->format('d-m-Y') : '') }}">
                                <span class="text-danger error-message small" id="error-from_date"></span>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">To Date</label>
                                <input type="text" class="form-control datepicker" name="to_date" id="to_date"
                                    value="{{ old('to_date', optional($demand)->to_date ? \Carbon\Carbon::parse($demand->to_date)->format('d-m-Y') : '') }}">
                                <span class="text-danger error-message small" id="error-to_date"></span>
                            </div>
                        </div>

                        <!-- FCI Details -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">FCI Details</h4>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">FCI Godown List</label>
                                <select name="fci_id" class="form-control select2">
                                    <option value="">Select FCI</option>
                                    @foreach ($fci as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('fci_id', optional($demand)->fci_id) == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-message small" id="error-fci_id"></span>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Upload Authorization</label>
                                <input type="file" name="fci_docs" class="form-control">
                                @if ($mode === 'edit' && $demand->fci_docs)
                                    <a href="{{ asset('storage/' . $demand->fci_docs) }}" target="_blank">View existing</a>
                                @endif
                                <span class="text-danger error-message small" id="error-fci_docs"></span>
                            </div>
                        </div>

                        <!-- Quantity, Supplier -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">Supply Details</h4>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-bold">Quantity of FR</label>
                                <div class="input-group">
                                    <input type="text" name="quantity" class="form-control"
                                        value="{{ old('quantity', optional($demand)->quantity) }}">
                                    <select name="quantity_unit" class="form-select">
                                        <option value="">Unit</option>
                                        <option value="kg"
                                            {{ old('quantity_unit', optional($demand)->quantity_unit) == 'kg' ? 'selected' : '' }}>
                                            kg</option>
                                        <option value="g"
                                            {{ old('quantity_unit', optional($demand)->quantity_unit) == 'g' ? 'selected' : '' }}>
                                            g</option>
                                        <option value="packets"
                                            {{ old('quantity_unit', optional($demand)->quantity_unit) == 'packets' ? 'selected' : '' }}>
                                            packets</option>
                                    </select>
                                </div>
                                <span class="text-danger error-message small" id="error-quantity"></span>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label fw-bold">Supplier/Vendor List</label>
                                <select name="supplier_id[]" class="form-control select2" multiple>
                                    @foreach ($supplier as $item)
                                        <option value="{{ $item->id }}"
                                            {{ in_array($item->id, old('supplier_id', $selected_suppliers ?? [])) ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-message small" id="error-supplier_id"></span>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label fw-bold">Upload Authorization</label>
                                <input type="file" name="supplier_docs" class="form-control">
                                @if ($mode === 'edit' && $demand->supplier_docs)
                                    <a href="{{ asset('storage/' . $demand->supplier_docs) }}" target="_blank">View
                                        existing</a>
                                @endif
                                <span class="text-danger error-message small" id="error-supplier_docs"></span>
                            </div>
                        </div>

                        <!-- HCM/THR -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">Requirement Details</h4>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">HCM</label>
                                <div class="input-group">
                                    <input type="text" name="hcm_number" class="form-control"
                                        value="{{ old('hcm_number', optional($demand)->hcm_number) }}">
                                    <select name="hcm_unit" class="form-select">
                                        <option value="">Unit</option>
                                        <option value="meals"
                                            {{ old('hcm_unit', optional($demand)->hcm_unit) == 'meals' ? 'selected' : '' }}>
                                            meals</option>
                                        <option value="plates"
                                            {{ old('hcm_unit', optional($demand)->hcm_unit) == 'plates' ? 'selected' : '' }}>
                                            plates</option>
                                        <option value="servings"
                                            {{ old('hcm_unit', optional($demand)->hcm_unit) == 'servings' ? 'selected' : '' }}>
                                            servings</option>
                                    </select>
                                </div>
                                <span class="text-danger error-message small" id="error-hcm_number"></span>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">THR</label>
                                <div class="input-group">
                                    <input type="text" name="thr_number" class="form-control"
                                        value="{{ old('thr_number', optional($demand)->thr_number) }}">
                                    <select name="thr_unit" class="form-select">
                                        <option value="">Unit</option>
                                        <option value="packets"
                                            {{ old('thr_unit', optional($demand)->thr_unit) == 'packets' ? 'selected' : '' }}>
                                            packets</option>
                                        <option value="kg"
                                            {{ old('thr_unit', optional($demand)->thr_unit) == 'kg' ? 'selected' : '' }}>kg
                                        </option>
                                        <option value="boxes"
                                            {{ old('thr_unit', optional($demand)->thr_unit) == 'boxes' ? 'selected' : '' }}>
                                            boxes</option>
                                    </select>
                                </div>
                                <span class="text-danger error-message small" id="error-thr_number"></span>
                            </div>
                        </div>

                        <!-- DSWO/CDPO/Supervisor/AWC -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="fw-bold mb-3 border-bottom pb-2">Distribution Details</h4>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">DSWO</label>
                                <select name="selected_districts[]" class="form-control select2" id="selected_districts"
                                    multiple>
                                    @foreach ($districts as $item)
                                        <option value="{{ $item->id }}"
                                            {{ in_array($item->id, old('selected_districts', $selected_districts ?? [])) ? 'selected' : '' }}>
                                            {{ $item->district_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-message small" id="error-selected_districts"></span>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">CDPO</label>
                                <select name="CDPO[]" id="block_name" class="form-control select2" multiple>
                                    @if (isset($selected_blocks))
                                        @foreach ($selected_blocks as $id => $name)
                                            <option value="{{ $id }}" selected>{{ $name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <span class="text-danger error-message small" id="error-CDPO"></span>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Supervisor</label>
                                <select name="supervisor_id[]" id="supervisor_id" class="form-control select2" multiple>
                                    @if (isset($selected_supervisors))
                                        @foreach ($selected_supervisors as $id => $name)
                                            <option value="{{ $id }}" selected>{{ $name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <span class="text-danger error-message small" id="error-supervisor_id"></span>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">AWC</label>
                                <select name="awc[]" id="awc_list" class="form-control select2" multiple>
                                    @if (isset($selected_awcs))
                                        @foreach ($selected_awcs as $id => $name)
                                            <option value="{{ $id }}" selected>{{ $name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <span class="text-danger error-message small" id="error-awc"></span>
                            </div>
                        </div>

                        <!-- Form Footer -->
                        <div class="row mt-4">
                            <div class="col-12 d-flex justify-content-end border-top pt-3">
                                <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
                                <button type="button" id="generateDemandBtn" class="btn btn-success">
                                    {{ $mode === 'edit' ? 'Update Demand' : 'Generate Demand' }}
                                </button>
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
                    $('#awc_list').empty();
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
                        $('#awc_list').prop('disabled', true);
                    },
                    success: function(response) {
                        let $awcSelect = $('#awc_list');
                        $awcSelect.empty().prop('disabled', false);
                        $awcSelect.append(
                            '<option disabled value="">Select AWC</option>');

                        response.forEach(function(awc) {
                            $awcSelect.append('<option selected value="' +
                                awc.id +
                                '">' + awc.center_name + '</option>');
                        });
                        // $awcSelect.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        toastr.error("Error loading supervisors: " + error);
                        $('#awc_list').prop('disabled', false);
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
                    url: "{{ url('snp/demonds') }}",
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
                            window.location.href = "{{ route('demonds.index') }}";
                        });
                    },
                    error: function(xhr) {
                        $('#generateDemandBtn').prop('disabled', false).html(
                            '<i class="fas fa-plus-circle me-2"></i>Generate Demand');

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, messages) {
                                $('#error-' + key).text(messages[0]);
                            });
                            toastr.error("Please correct the errors in the form.");
                        } else {
                            toastr.error("An unexpected error occurred. Please try again.");
                        }
                    }
                });
            });
        });
    </script>
@endsection
