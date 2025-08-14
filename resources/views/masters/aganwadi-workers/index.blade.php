@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="  dashborad-title">
                <h1 class="dashboard-heading">Aganwadi Workers List</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container py-3 px-5" id="cont-table">
        @can('awc_workers_create')
            <div class="d-flex justify-content-end gap-2 align-items-center mb-3">

                <a href="{{ route('aganwadi.create') }}" class="btn btn-success">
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
                            <th>Name</th>
                            <th>Husband Name</th>
                            <th>Date of Birth</th>
                            <th>Age</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Address</th>
                            @canany(['awc_workers_update', 'awc_workers_delete'])
                                <th>Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>


                        @foreach ($aganwadi as $key => $aganwadi)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td> {{ $aganwadi->name }}</td>
                                <td> {{ $aganwadi->husband_name }}</td>
                                <td> {{ $aganwadi->dob }}</td>
                                <td> {{ $aganwadi->age }}</td>
                                <td> {{ $aganwadi->mobile }}</td>
                                <td> {{ $aganwadi->email }}</td>
                                <td> {{ $aganwadi->address }}</td>
                                @canany(['awc_workers_update', 'awc_workers_delete'])
                                    <td>
                                        @can('awc_workers_update')
                                            <a href="#" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                                        @endcan
                                        @can('awc_workers_delete')
                                            <a href="#" class="btn btn-danger btn-action"><i class="fas fa-trash-alt"></i></a>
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
</script>


<script>
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 8000); // 8 seconds
</script>
