@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="dashborad-title">
                <h1 class="dashboard-heading">Edit Anganwadi Worker</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container-fluid px-5 py-4">


        <form action="{{ route('awc.update', $awc->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="bg-white p-4 rounded shadow-sm mt-3">
                <div class="row row-cols-1 row-cols-md-4 g-3">

                    <div class="col">
                        <label><strong>District</strong></label>
                        <select class="form-control select2" name="district_id" id="district_id">
                            <option value="">Select District</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}"
                                    {{ $awc->district_id == $district->id ? 'selected' : '' }}>
                                    {{ $district->district_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col">
                        <label><strong>Project / CDPO</strong></label>
                        <select class="form-control select2" name="block_id" id="block_id">
                            <option value="">Select Project/CDPO</option>
                            @foreach ($blocks as $block)
                                <option value="{{ $block->id }}" {{ $awc->block_id == $block->id ? 'selected' : '' }}>
                                    {{ $block->block_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col">
                        <label><strong>Supervisor</strong></label>
                        <select class="form-control select2" name="supervisor_id" id="supervisor_id">
                            <option value="">Select Supervisor</option>
                            @foreach ($supervisors as $sup)
                                <option value="{{ $sup->id }}" {{ $awc->supervisor_id == $sup->id ? 'selected' : '' }}>
                                    {{ $sup->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col">
                        <label><strong>Center ID</strong></label>
                        <input type="text" class="form-control mt-3" name="center_id" value="{{ $awc->center_id }}"
                            readonly>
                    </div>

                    <div class="col">
                        <label><strong>Center Name</strong></label>
                        <input type="text" class="form-control mt-3" name="center_name" value="{{ $awc->center_name }}">
                    </div>

                    <div class="col">
                        <label><strong>Center Address</strong></label>
                        <textarea class="form-control mt-3" name="center_address">{{ $awc->center_address }}</textarea>
                    </div>

                    <div class="col">
                        <label><strong>Status</strong></label>
                        <select class="form-control" name="status">
                            <option value="">Select Status</option>
                            <option value="active" {{ $awc->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $awc->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('awc.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        $(document).ready(function() {
            const selectedDistrict = "{{ $awc->district_id ?? '' }}";
            const selectedBlock = "{{ $awc->block_id ?? '' }}";
            const selectedSupervisor = "{{ $awc->supervisor_id ?? '' }}";

            // Set district dropdown if value exists
            if (selectedDistrict) {
                $('#district_id').val(selectedDistrict).trigger('change');
            }

            // On district change -> load blocks
            $('#district_id').on('change', function() {
                let districtId = $(this).val();
                if (!districtId) return;

                $.ajax({
                    url: "{{ route('get.block') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        district_ids: [districtId]
                    },
                    success: function(blocks) {
                        let $block = $('#block_id');
                        $block.empty().append('<option value="">Select Project/CDPO</option>');

                        blocks.forEach(block => {
                            $block.append(
                                `<option value="${block.id}">${block.block_name}</option>`
                            );
                        });

                        // Set selected block after blocks are loaded
                        if (selectedBlock) {
                            $block.val(selectedBlock).trigger('change');
                        }
                    },
                    error: function() {
                        toastr.error("Unable to load blocks.");
                    }
                });
            });

            // On block change -> load supervisors
            $('#block_id').on('change', function() {
                let blockId = $(this).val();
                if (!blockId) return;

                $.ajax({
                    url: "{{ route('get.supervisor') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        blocks_ids: [blockId]
                    },
                    success: function(supervisors) {
                        let $supervisor = $('#supervisor_id');
                        $supervisor.empty().append(
                            '<option value="">Select Supervisor</option>');

                        supervisors.forEach(sup => {
                            $supervisor.append(
                                `<option value="${sup.id}">${sup.name}</option>`);
                        });

                        // Set selected supervisor after loading
                        if (selectedSupervisor) {
                            $supervisor.val(selectedSupervisor);
                        }
                    },
                    error: function() {
                        toastr.error("Unable to load supervisors.");
                    }
                });
            });
        });
    </script>
@endsection
