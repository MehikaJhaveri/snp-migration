@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="dashborad-title">
                <h1 class="dashboard-heading">Add Anganwadi Workers</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container-fluid px-5 py-4">
        <form action="{{ route('awc.store') }}" method="POST">
            @csrf
            <div class="bg-white p-4 rounded shadow-sm mt-3">
                <div class="row row-cols-1 row-cols-md-4 g-3">

                    <div class="col">
                        <label><strong>District</strong></label>
                        <select class="form-control select2" name="district_id" id="district_id">
                            <option value="">Select District</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}"
                                    {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                    {{ $district->district_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('district_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col">
                        <label><strong>Project / CDPO</strong></label>
                        <select class="form-control select2" name="block_id" id="block_id">
                            <option value="">Select Project/CDPO</option>
                        </select>
                        @error('block_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col">
                        <label><strong>Supervisor</strong></label>
                        <select class="form-control select2" name="supervisor_id" id="supervisor_id">
                            <option value="">Select Supervisor</option>
                        </select>
                        @error('supervisor_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col">
                        <label><strong>Center ID</strong></label>
                        <input type="text" class="form-control mt-3" name="center_id" placeholder="Center ID"
                            value="{{ old('center_id') }}">
                        @error('center_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col">
                        <label><strong>Center Name</strong></label>
                        <input type="text" class="form-control mt-3" name="center_name" placeholder="Center Name"
                            value="{{ old('center_name') }}">
                        @error('center_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col">
                        <label><strong>Center Address</strong></label>
                        <textarea class="form-control mt-3" name="center_address" placeholder="Center Address">{{ old('center_address') }}</textarea>
                        @error('center_address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col">
                        <label><strong>Status</strong></label>
                        <select class="form-control" name="status">
                            <option value="">Select Status</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <!-- Submit Button -->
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
        $('#district_id').on('change', function() {
            let selectedDistrictId = $(this).val();

            if (!selectedDistrictId) return;

            $.ajax({
                url: "{{ route('get.block') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    district_ids: [selectedDistrictId]
                },
                success: function(response) {
                    let $blockSelect = $('#block_id');
                    $blockSelect.empty();
                    $blockSelect.append('<option value="">Select Block</option>');
                    response.forEach(function(block) {
                        $blockSelect.append('<option value="' + block.id + '">' + block
                            .block_name + '</option>');
                    });
                    $blockSelect.trigger('change');
                },
                error: function(xhr, status, error) {
                    toastr.error("Error: " + error);
                }
            });
        });

        $('#block_id').on('change', function() {
            let selectedBlockId = $(this).val();
            if (!selectedBlockId) return;

            $.ajax({
                url: "{{ route('get.supervisor') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    blocks_ids: [selectedBlockId]
                },
                success: function(response) {
                    let $supervisorSelect = $('#supervisor_id');
                    $supervisorSelect.empty();
                    $supervisorSelect.append('<option value="">Select Supervisor</option>');
                    response.forEach(function(sup) {
                        $supervisorSelect.append('<option value="' + sup.id + '">' + sup.name +
                            '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    toastr.error("Error: " + error);
                }
            });
        });
    </script>
@endsection
