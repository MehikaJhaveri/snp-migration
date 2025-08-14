@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="  dashborad-title">
                <h1 class="dashboard-heading">Site Identity</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container py-3 px-5" id="cont-table">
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
                            <!-- <th>Address ID</th> -->
                            <th>Address Name</th>
                            <th>Header Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>


                        @foreach ($address as $key => $addresses)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <!-- <td> {{ @$addresses->id }}</td> -->
                                <td> <span style="font-size: 12px;width: 200px; word-wrap: break-word; overflow-wrap: break-word; white-space: normal;"> {{ @$addresses->address }} </span></td>
                                <td> {{ @$addresses->header_name }}</td>
                                <td> {{ @$addresses->status }}</td>
                                <td>
                                    <a href="{{ url('snp/setting/' . $addresses->id . '/edit') }}"
                                        class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                                    </a>
                                </td>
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

            </script>
@endsection
