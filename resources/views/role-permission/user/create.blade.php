@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad   d-flex">
            <div class="  dashborad-title">


                <h1 class="dashboard-heading">Add User</h1>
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
        <form action="{{ url('snp/users') }}" method="POST">
            @csrf
            <div class="bg-white p-4 rounded shadow-sm mt-3">
                <div class="row row-cols-1 row-cols-md-4 g-3">

                    <div class="col">
                        <label class=""><strong>Name</strong></label>
                        <input type="text" class="form-control mt-3" name="name" required>
                    </div>

                    <div class="col">
                        <label class=""><strong>Mobile</strong></label>
                        <input type="number" class="form-control mt-3" name="mobile" required>
                    </div>
                    <div class="col">
                        <label class=""><strong>Email</strong></label>
                        <input type="email" class="form-control mt-3" name="email" required>
                    </div>
                    <div class="col">
                        <label class=""><strong>Password</strong></label>
                        <input type="text" class="form-control mt-3" name="password" required>
                    </div>
                    <div class="col">
                        <label class=""><strong>Roles</strong></label>
                        <select class="form-control mt-3 select2" id="role" name="role_id">
                            <option valjue=""> Select Role </option>
                            @foreach ($roles as $key => $role)
                                <option value="{{ $role }}">{{ $key }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col selected_districts">
                        <label class=""><strong>District Social Welfare</strong></label>
                        <select class="form-control select2" id="selected_districts" name="district_id">
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}">{{ $district->district_name }}</option>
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



                </div>

                <!-- Add Anganwadi Button -->
                <div class="mt-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="reset" class="btn btn-warning text-white">Reset</button>
                    </div>
                </div>
            </div>
        </form>


    </div>
    <script>
        $(document).ready(function() {
            $('#role').on('change', function() {
                let selectedRoleIds = $(this).val();
                if (selectedRoleIds == 5 || selectedRoleIds == 3 || selectedRoleIds == 4) {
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
                            $blockSelect.append('<option selected value="' + block
                                .id +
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
        });
    </script>
@endsection
