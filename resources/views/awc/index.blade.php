@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="  dashborad-title">
                <h1 class="dashboard-heading">Aganwadi List</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container py-3 px-5" id="cont-table">
        @can('awc_create')
            <div class="d-flex justify-content-end gap-2 align-items-center mb-3">

                <a href="{{ route('awc.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add
                </a>
            </div>
        @endcan
        <div class="bg-white rounded shadow-sm p-3">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif
            <div class="table-responsive">
                <table id="example" class="display nowrap table table-bordered table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Center ID</th>
                            <th>Center Name</th>
                            <th>Center Address</th>
                            <th>Supervisor</th>
                            <th>Distrct</th>
                            <th>Proejct /CDPO</th>
                            <th>Status</th>
                            @canany(['awc_update', 'awc_delete'])
                                <th>Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($aganwadi as $key => $aganwadi)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td> {{ @$aganwadi->center_id }}</td>
                                <td> {{ @$aganwadi->center_name }}</td>
                                <td> {{ @$aganwadi->center_address }}</td>
                                <td> {{ @$aganwadi->supervisor->name }}</td>
                                <td> {{ @$aganwadi->district->district_name }}</td>
                                <td> {{ @$aganwadi->block->block_name }}</td>
                                <td> {{ strtoupper($aganwadi->status) }}</td>
                                @canany(['awc_update', 'awc_delete'])
                                    <td>
                                        @can('awc_update')
                                            <a href="{{ url('snp/awc/' . $aganwadi->id . '/edit') }}"
                                                class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                                        @endcan
                                        @can('awc_delete')
                                            <a href="javascript:void(0);" class="btn btn-danger btn-action delete-btn"
                                                data-id="{{ $aganwadi->id }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        @endcan
                                    </td>
                                @endcanany
                            </tr>
                        @endforeach
                        <!-- Add more rows here -->

                    </tbody>

                </table>

            </div>

        </div>

    </div>



    <script>
        $(document).ready(function() {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-center-center",
                "timeOut": "8000"
            };

            @if (session('success'))
                toastr.success("{{ session('success') }}");
            @endif

            @if (session('error'))
                toastr.error("{{ session('error') }}");
            @endif

            @if (session('info'))
                toastr.info("{{ session('info') }}");
            @endif

            @if (session('warning'))
                toastr.warning("{{ session('warning') }}");
            @endif


        });

        $(document).on('click', '.delete-btn', function() {
            var id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/snp/awc/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Record deleted successfully.',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Try again.'
                            });
                        }
                    });
                }
            });
        });
    </script>
@endsection
