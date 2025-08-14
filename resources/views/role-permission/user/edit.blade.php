@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad   d-flex">
            <div class="  dashborad-title">


                <h1 class="dashboard-heading">Edit User</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>
    <div class="container-fluid px-5 py-4">

        @if ($errors->any())
            <div>
                <script>
                    toastr.error("{{ $errors->first() }}");
                </script>
            </div>
        @endif
        <!-- Form Card -->
        <form action="{{ url('snp/users/' . $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="bg-white p-4 rounded shadow-sm mt-3">
                <div class="row row-cols-1 row-cols-md-4 g-3">

                    <div class="col">
                        <label class=""><strong>Name</strong></label>
                        <input type="text" class="form-control mt-3" value="{{ $user->name }}" name="name" required>
                    </div>

                    <div class="col">
                        <label class=""><strong>Mobile</strong></label>
                        <input type="number" class="form-control mt-3" value="{{ $user->mobile }}" name="mobile">
                    </div>
                    <div class="col">
                        <label class=""><strong>Email</strong></label>
                        <input type="email" class="form-control mt-3" value="{{ $user->email }}" name="email">
                    </div>
                    <div class="col">
                        <label class=""><strong>Password</strong></label>
                        <input type="text" class="form-control mt-3" name="password">
                    </div>
                    <div class="col">

                        <label class=""><strong>Roles</strong></label>
                        <select class="form-control mt-3 select2" id="role" name="role_id">
                            <option valjue=""> Select Role </option>
                            @foreach ($roles as $key => $role)
                                <option value="{{ $role }}" {{ $role == $user->role_id ? 'selected' : '' }}>
                                    {{ $key }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col selected_districts">
                        <label class=""><strong>District Social Welfare</strong></label>
                        <select class="form-control select2" id="selected_districts" name="district_id">
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}"
                                    {{ $district->id == @$user->UserDetail->district_id ? 'selected' : '' }}>
                                    {{ $district->district_name }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger error-message small" id="error-selected_districts"></span>
                    </div>
                    <div class="col block_name">
                        <label class=""><strong>Project/CDPO</strong></label>
                        <select class="form-control select2" name="block_id" id="block_name">
                            <option value="">Select Project/CDPO</option>
                        </select>
                        <span class="text-danger error-message small" id="error-CDPO"></span>
                    </div>


                    <div class="col supervisor">
                        <label class="form-label fw-bold">Supervisor</label>
                        <select class="form-control select2" id="supervisor_id" name="supervisor_id">
                        </select>
                        <span class="text-danger error-message small" id="error-supervisor_id"></span>
                    </div>
                    <div class="col awc">
                        <label class="form-label fw-bold">AWC</label>
                        <select class="form-control select2" id="awcDetailsContainer" name="awc_id">
                        </select>
                        <span class="text-danger error-message small" id="error-supervisor_id"></span>
                    </div>

                </div>

                <!-- Add Anganwadi Button -->
                <div class="mt-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>

                    </div>
                </div>
            </div>
        </form>


    </div>
    <script>
        $(document).ready(function() {
            let block_id = "{{ @$user->UserDetail->block_id }}";
            let selected_districts = "{{ @$user->UserDetail->district_id }}";
            if (selected_districts) {

                setTimeout(function() {
                    $('#selected_districts').trigger('change');
                    $('#role').trigger('change');
                }, 500);


            }

            $('#role').on('change', function() {
                let selectedRoleIds = parseInt($(this).val()); // convert to number if value is string
                let allowedRoles = [3, 4, 5, 6];

                if (allowedRoles.includes(selectedRoleIds)) {
                    $("#selected_districts").attr('disabled', false);
                    $("#block_name").attr('disabled', false);
                    $(".selected_districts").removeClass('hidden');
                    $(".block_name").removeClass('hidden');
                } else {
                    $(".selected_districts").addClass('hidden');
                    $("#selected_districts").attr('disabled', true);
                    $("#block_name").attr('disabled', true);
                    $(".block_name").addClass('hidden');
                }

            });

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
                            $blockSelect.append('<option  value="' + block
                                .id +
                                '">' +
                                block.block_name + '</option>');
                        });
                        if (block_id) {
                            $('#block_name').val(block_id).trigger('change');
                        }
                        $blockSelect.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        toastr.error("Error loading blocks: " + error);
                        $('#block_name').prop('disabled', false);
                    }
                });
            });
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
                        let $awcSelect = $('#awcDetailsContainer');
                        $awcSelect.empty().prop('disabled', false);
                        $awcSelect.append(
                            '<option  value="">Select AWC</option>');

                        response.forEach(function(awc) {
                            $awcSelect.append('<option selected value="' +
                                awc.id +
                                '">' + awc.center_name + '</option>');
                        });

                    },
                    error: function(xhr, status, error) {
                        toastr.error("Error loading AWC data: " + error);
                    }
                });
            });
        });
    </script>
@endsection
