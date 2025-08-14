@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="  dashborad-title">
                <h1 class="dashboard-heading">Demand List</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container py-3 px-5" id="cont-table">

        <div class="d-flex justify-content-end gap-2 align-items-center mb-3">

            <a href="{{ route('awc.dispatch.create', $demand_id) }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Add Distribute
            </a>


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
                            <th>Beneficiary Name</th>
                            <th>SUB LOT</th>
                            <th>Distribute H.C.M </th>
                            <th>Distribute T.H.R</th>
                        </tr>
                    </thead>


                    <tbody>
                        @foreach ($distribute as $key => $value)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ @$value->beneficery->name ?? '-' }}</td>
                                <td>SL{{ $value->sub_lot_id ?? '-' }}</td>
                                <td>{{ $value->hcm_numbers ?? '0' }}</td>
                                <td>{{ $value->thr_numbers ?? '0' }}</td>
                            </tr>
                        @endforeach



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
@endsection
