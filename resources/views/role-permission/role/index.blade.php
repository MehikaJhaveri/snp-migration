@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="  dashborad-title">
                <h1 class="dashboard-heading">Roles List</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container py-3 px-5" id="cont-table">
        @can('roles_create')
            <div class="d-flex justify-content-end gap-2 align-items-center mb-3">

                <a href="{{ url('snp/roles/create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add Role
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
                            @canany(['roles_update', 'roles_delete'])
                                <th>Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($role as $key => $role)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td> {{ $role->name }}</td>
                                @canany(['roles_update', 'roles_delete'])
                                    <td>
                                        @can('roles_update')
                                            <a href="{{ url('snp/roles/' . $role->id . '/give-permission') }}"
                                                class="btn btn-success btn-action">
                                                Add / Edit Role-Permission
                                            </a>
                                            <a href="{{ url('snp/roles/' . $role->id . '/edit') }}"
                                                class="btn btn-warning btn-action">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        {{-- <a href="{{ url('snp/roles/'.$role->id.'/delete') }}" class="btn btn-danger btn-action"><i
                                    class="fas fa-trash-alt"></i></a> --}}
                                    </td>
                                @endcanany
                            </tr>
                        @endforeach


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
