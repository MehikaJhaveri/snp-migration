@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="  dashborad-title">
                <h1 class="dashboard-heading">Beneficery Masters List</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container py-3 px-5" id="cont-table">
        <div class="d-flex justify-content-end gap-2 align-items-center mb-3">
            @can('beneficery_create')
                <a href="{{ route('beneficery.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add
                </a>
            @endcan
        </div>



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
                            <th>Husband/Father Name</th>
                            <th>Date of Birth</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            @canany(['beneficery_update', 'beneficery_delete'])
                                <th>Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>


                        @foreach ($beneficery as $key => $beneficery)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td> {{ $beneficery->name }}</td>
                                <td> {{ $beneficery->husband_or_father_name }}</td>
                                <td> {{ $beneficery->dob }}</td>
                                <td> {{ $beneficery->mobile }}</td>
                                <td> {{ $beneficery->email }}</td>

                                @canany(['beneficery_update', 'beneficery_delete'])
                                    <td>
                                        @can('beneficery_update')
                                            <a href="#" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                                        @endcan
                                        @can('beneficery_delete')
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
