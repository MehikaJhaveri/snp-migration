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
        @can('demand_create')
            <div class="d-flex justify-content-end gap-2 align-items-center mb-3">

                <a href="{{ url('snp/demands/create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add Demand
                </a>
                <a href="{{ route('demand.export') }}" class="btn btn-success">
                    Export Demand Excel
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
                            <th>Demand ID</th>
                            <th>FCI</th>
                            <th>FCI document</th>
                            <th>Request Date</th>
                            <th>Supplier Name</th>
                            <th>Status</th>
                            @canany(['demand_update', 'demand_delete'])
                                <th>Action</th>
                            @elseif($role_id == 4 || $role_id == 6)
                                <th>Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($demonds as $key => $demond)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td> @can('demand_view')
                                        <a href="{{ route('demands.view', $demond->id) }}">DMD-{{ 1000 + $demond->id }}</a>
                                    @else
                                        DMD-{{ 1000 + $demond->id }}
                                    @endcan
                                </td>
                                <td>{{ @$demond->fci->name ?? 'NA' }}</td>
                                <td><a href="{{ asset('storage/' . $demond->fci_docs) }}" target="_blank">
                                        View Document
                                    </a></td>
                                <td>{{ date('Y-m-d', strtotime($demond->from_date)) }}<br>{{ date('Y-m-d', strtotime($demond->to_date)) }}
                                </td>
                                <td> {{ @$demond->supplier->name ?? 'NA' }} </td>


                                <td>
                                    @php
                                        if ($demond->status == 'rejected') {
                                            $status = 'danger';
                                        } elseif ($demond->status == 'demand_generated') {
                                            $status = 'warning';
                                        } else {
                                            $status = 'success';
                                        }
                                    @endphp
                                    <label class="badge bg-{{ $status }} mx-1">
                                        {{ $demond->status ? ucwords(str_replace('_', ' ', $demond->status)) : 'NA' }}
                                        @if (@$demond->demandStatus)
                                            - {{ date('Y-m-d', strtotime($demond->demandStatus->created_at)) }}
                                        @else
                                            {{ date('Y-m-d', strtotime($demond->created_at)) }}
                                        @endif
                                    </label>
                                </td>
                                @canany(['demand_update', 'demand_delete'])
                                    <td>
                                        @can('demand_view')
                                            {{-- <a href="{{ route('demonds.view', $demond->id) }}" class="btn btn-info btn-action"><i
                                                    class="fas fa-eye"></i></a> --}}
                                        @endcan
                                        @php

                                            if (
                                                $demond->status == 'demand_generated' ||
                                                $demond->status == 'supplier_accepted'
                                            ) {
                                                $dispatchClass = 'warning';
                                                $dispatchStatus = 0;
                                            } else {
                                                $dispatchClass = 'success';
                                                $dispatchStatus = 1;
                                            }

                                            if (@$demond->ingredient_source_exists) {
                                                $is_ingredient = 1;
                                            } else {
                                                $is_ingredient = 0;
                                            }
                                            if (@$demond->demand_lab_report_exists) {
                                                $labClass = 'success';
                                                $is_labreport = 1;
                                            } else {
                                                $labClass = 'warning';
                                                $is_labreport = 0;
                                            }

                                            if ($demond->status == 'rejected') {
                                                $labClass = 'hidden';
                                                $dispatchClass = 'hidden';
                                            }

                                        @endphp

                                        @if (($role_id == 8 && $demond->status == 'demand_generated') || ($role_id == 7 && $demond->status == 'fci_accepted'))
                                            @php

                                                if ($role_id == 8) {
                                                    $role_name = 'fci';
                                                } else {
                                                    $role_name = 'supplier';
                                                }
                                            @endphp

                                            <a href="javascript:void(0);" class="btn btn-sm   btn-action AcceptOrRejected"
                                                data-demand-id="{{ $demond->id }}"
                                                data-ingredient_exists="{{ $is_ingredient }}" data-auth="{{ $role_name }}">
                                                <img height="25" width="25" src="{{ url('imgs/approved.png') }}"
                                                    title="Demand Accept / Reject"></i>
                                            </a>
                                        @endif
                                        @if (@$check_supplier)
                                            {{-- <a href="javascript:void(0);"
                                                class="btn btn-sm  {{ $demand_generate }} btn-action AcceptOrRejected"
                                                data-demand-id="{{ $demond->id }}"
                                                data-ingredient_exists="{{ $is_ingredient }}" data-auth="supplier">
                                                <img height="25" width="25" src="{{ url('imgs/approved.png') }}"
                                                    title="Demand Accept / Reject"></i>
                                            </a> --}}

                                            {{-- <a href="javascript:void(0);"
                                                class="btn btn-sm btn-{{ $labClass }} btn-action upload-btn"
                                                data-demand-id="{{ $demond->id }}"
                                                data-ingredient_exists="{{ $is_ingredient }}">
                                                <i class="fas fa-upload"
                                                    title="{{ $is_labreport ? 'View report' : 'Upload Report' }}"></i>
                                            </a> --}}


                                            {{-- <a href="javascript:void(0);"
                                                class="btn btn-sm btn-{{ $dispatchClass }} btn-action dispatch-btn"
                                                data-demand-id="{{ $demond->id }}" data-lab-status="{{ $is_labreport }}"
                                                data-demand-status="{{ $dispatchStatus }}">
                                                <i title="Dispatch" id="dispatch" class="fas fa-truck"></i>
                                            </a> --}}
                                        @endif

                                        @can('demand_update')
                                            {{-- <a href="{{ url('snp/demonds/' . $demond->id . '/edit') }}"
                                                class="btn btn-warning btn-action">
                                                <i class="fas fa-edit"></i>
                                            </a> --}}
                                        @endcan
                                        @can('demand_delete')
                                            {{-- <a href="{{ url('snp/demonds/' . $demond->id . '/delete') }}"
                                                class="btn btn-danger btn-action"><i class="fas fa-trash-alt"></i></a> --}}
                                        @endcan
                                    </td>
                                @elseif($role_id == 4 || $role_id == 6)
                                    <td>
                                        <a href="{{ route('demands.details', $demond->id) }}" title="Accept Demand">
                                            <i class="fas fa-box-open"></i>
                                        </a>
                                        <a href="{{ route('awc.distribute.list', $demond->id) }}" title="Accept Demand">
                                            <i class="fas fa-box-open"></i>
                                        </a>
                                        {{-- <a href="{{ route('awc.dispatch.create', $demond->id) }}" title="Accept Demand">
                                            <i class="fas fa-box-open"></i>
                                        </a> --}}
                                    </td>
                                @endcanany
                            </tr>
                        @endforeach


                    </tbody>

                </table>

            </div>

        </div>

    </div>
    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="uploadForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="demand_id" id="modal_demand_id">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Upload Lab Report</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body row">
                        <div class="col-md-6 mb-3">
                            <label for="lab_name" class="form-label">Lab Name</label>
                            <input type="text" class="form-control" name="lab_name" id="lab_name">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="test_date" class="form-label">Test Date</label>
                            <input type="date" class="form-control" name="test_report_date" id="test_report_date">
                        </div>


                        <div class="col-md-6 mb-3 uploadReport">
                            <label for="test_file" class="form-label ">Upload Report</label>
                            <input type="file" class="form-control " name="report"
                                accept=".pdf,.jpg,.png,.jpeg,.doc,.docx">
                        </div>
                        <div class="col-md-6 mb-3" id='report'>

                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="remarks" class="form-label">Remarks (optional)</label>
                            <textarea class="form-control" name="remarks" rows="3" id="remark"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" id="submitUploadBtn" class="btn btn-success uploadReport">
                            <i class="fas fa-upload"></i> Submit
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <script>
        $(document).ready(function() {

            $('.upload-btn').click(function() {
                let demandId = $(this).data('demand-id');
                let ingredient_exists = $(this).data('ingredient_exists');

                if (!ingredient_exists) {

                    Swal.fire({
                        icon: 'info',
                        title: 'Warning',
                        text: 'Please accept the demand or fill in the Ingredient Details before proceeding.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                    return;

                }


                $('#modal_demand_id').val(demandId);
                $('.uploadReport').removeClass('hidden');
                $('.appendReport').remove();
                $('#uploadForm').find('input, textarea').attr('disabled', false);
                $.ajax({
                    url: "{{ route('view.lab.report') }}",
                    method: 'GET',
                    data: {
                        demand_id: demandId
                    },
                    success: function(res) {
                        let data = res?.data;
                        if (data) {
                            $('.uploadReport').addClass('hidden');
                            $('#lab_name').val(data?.lab_name);
                            $('#test_report_date').val(data?.test_report_date);
                            $('#remark').val(data?.remarks);
                            if (data.report) {
                                $('#uploadForm').find('input, textarea').attr('disabled', true);
                                let reportUrl = "{{ asset('storage') }}/" + data.report;
                                let reportLinkHtml = `
                                <label class="form-label appendReport">View Report</label><br>
                                <a href="${reportUrl}" target="_blank" class="appendReport btn btn-outline-primary btn-sm">
                                    <i class="fas fa-receipt" title="View Report"></i> View Uploaded Report
                                </a>
                            `;

                                $('#report').append(reportLinkHtml);
                            }
                        }

                        $('#uploadModal').modal('show');
                    },
                });
            });


            // $('#uploadForm').submit(function(e) {
            //     e.preventDefault();

            //     let form = $('#uploadForm')[0];
            //     let formData = new FormData(form);

            //     $('#submitUploadBtn').prop('disabled', true).html(
            //         '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Uploading...'
            //     );

            //     $.ajax({
            //         url: "{{ route('upload.lab.report') }}",
            //         method: 'POST',
            //         data: formData,
            //         contentType: false,
            //         processData: false,

            //         success: function(res) {
            //             Swal.fire('Success!', 'Lab report uploaded successfully!', 'success');

            //             $('#uploadModal').modal('hide');
            //             $('#submitUploadBtn').prop(
            //                 'disabled', false).html(
            //                 '<i class="fas fa-upload"></i> Submit');
            //         },
            //         error: function(xhr) {
            //             let response = xhr.responseJSON;
            //             $('#submitUploadBtn').prop('disabled', false).html(
            //                 '<i class="fas fa-upload"></i> Submit');
            //             if (xhr.status === 422 && response?.message) {
            //                 Swal.fire({
            //                     icon: 'error',
            //                     title: 'Validation Error',
            //                     text: response.message
            //                 });
            //             } else {
            //                 Swal.fire({
            //                     icon: 'error',
            //                     title: 'Upload Failed',
            //                     text: 'Something went wrong. Please try again.'
            //                 });
            //             }
            //         }

            //     });
            // });

            // $('.dispatch-btn').click(function(e) {
            //     let demandId = $(this).data('demand-id');
            //     let status = $(this).data('demand-status');
            //     let labStatus = $(this).data('lab-status');

            //     if (status == 1) {
            //         Swal.fire({
            //             icon: 'info',
            //             title: 'Already Dispatched',
            //             text: 'This demand has already been marked as dispatched.',
            //             confirmButtonColor: '#3085d6',
            //             confirmButtonText: 'OK'
            //         });
            //         return;
            //     }
            //     if (!labStatus) {
            //         Swal.fire({
            //             icon: 'info',
            //             title: 'Lab Report Required',
            //             text: 'Please upload the lab report before dispatching the demand.',
            //             confirmButtonColor: '#3085d6',
            //             confirmButtonText: 'OK'
            //         });
            //         return;
            //     }


            //     Swal.fire({
            //         title: 'Confirm Dispatch',
            //         text: "Are you sure you want to mark this demand as dispatched?",
            //         icon: 'warning',
            //         showCancelButton: true,
            //         confirmButtonColor: '#28a745', // Green
            //         cancelButtonColor: '#dc3545', // Red
            //         confirmButtonText: 'Yes, Dispatch',
            //         cancelButtonText: 'Cancel',
            //         width: '600px'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             $.ajax({
            //                 url: "{{ route('demandStatus') }}",
            //                 type: 'POST',
            //                 data: {
            //                     id: demandId,
            //                     status: "supplier_dispatched",
            //                     _token: "{{ csrf_token() }}"
            //                 },
            //                 success: function(response) {
            //                     Swal.fire('Dispatched!',
            //                         'The demand has been marked as dispatched.',
            //                         'success');
            //                     // Optional: reload or update UI
            //                 },
            //                 error: function() {
            //                     Swal.fire('Error',
            //                         'Something went wrong while dispatching.',
            //                         'error');
            //                 }
            //             });
            //         }
            //     });
            // });

        });
    </script>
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

            $('.AcceptOrRejected').click(function(e) {
                e.preventDefault();
                let demandId = $(this).data('demand-id');
                let auth = $(this).data('auth');

                Swal.fire({
                    title: 'Confirm Action',
                    text: "Do you want to accept or reject the selected demand?",
                    icon: 'question',
                    showDenyButton: true,
                    showCancelButton: false,
                    confirmButtonColor: '#28a745', // Accept
                    denyButtonColor: '#dc3545', // Reject
                    confirmButtonText: 'Accept',
                    denyButtonText: 'Reject',
                    width: '600px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let status = 'supplier_accepted';
                        if (auth == 'fci') {
                            status = 'fci_accepted';
                        }
                        $.ajax({
                            url: '{{ route('demandStatus') }}',
                            type: 'POST',
                            data: {
                                id: demandId,
                                status: status,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Accepted!',
                                    'The demand has been accepted.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });

                            },
                            error: function() {
                                Swal.fire('Error', 'Something went wrong.',
                                    'error');
                            }
                        });
                    } else if (result.isDenied) {
                        // Prompt for rejection reason
                        Swal.fire({
                            title: 'Reject Demand',
                            input: 'textarea',
                            inputLabel: 'Reason for Rejection',
                            inputPlaceholder: 'Enter your reason here...',
                            inputAttributes: {
                                'aria-label': 'Rejection reason'
                            },
                            showCancelButton: true,
                            confirmButtonText: 'Submit Rejection',
                            cancelButtonText: 'Cancel',
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            preConfirm: (reason) => {
                                if (!reason) {
                                    Swal.showValidationMessage('Rejection reason is ');
                                    return false;
                                }
                                return reason;
                            }
                        }).then((inputResult) => {
                            if (inputResult.isConfirmed) {
                                const rejectionReason = inputResult.value;
                                let status = 'rejected';
                                if (auth == 'fci') {
                                    status = 'fci_rejected';
                                }
                                $.ajax({
                                    url: '{{ route('demandStatus') }}',
                                    type: 'POST',
                                    data: {
                                        id: demandId,
                                        reason: rejectionReason,
                                        status: "rejected",
                                        _token: "{{ csrf_token() }}"
                                    },
                                    success: function(response) {
                                        Swal.fire({
                                            title: 'Rejected!',
                                            text: 'The demand has been rejected.',
                                            icon: 'success',
                                            timer: 2000,
                                            showConfirmButton: false
                                        }).then(() => {
                                            window.location.href =
                                                "{{ url('snp/demonds') }}";
                                        });




                                    },
                                    error: function() {
                                        Swal.fire('Error',
                                            'Something went wrong.',
                                            'error');
                                    }
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>


    <script>
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 8000); // 8 seconds
    </script>
@endsection
