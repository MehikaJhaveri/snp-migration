@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ url('css/toastr.min.css') }}">
    <script src="{{ url('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ url('js/toastr.min.js') }}"></script>
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="  dashborad-title">
                <h1 class="dashboard-heading">Districts List</h1>
                <p class="mb-0">User login as a {{ Auth::user()->getRoleNames()->first() }}</p>
            </div>
        </div>
    </div>



    <div class="container py-3 px-5" id="cont-table">
        <div class="d-flex justify-content-end gap-2 align-items-center mb-3">
            @can('add district')
                <a href="{{ route('district.create') }}" class="btn btn-success">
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
                            <th>District Name</th>
                            @canany(['district_update', 'district_delete'])
                                <th>Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>


                        @foreach ($district as $key => $district)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td> {{ $district->district_name }}</td>
                                @canany(['district_update', 'district_delete'])
                                    <td>
                                        @can('district_update')
                                            <a href="#" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                                        @endcan
                                        @can('district_delete')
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
