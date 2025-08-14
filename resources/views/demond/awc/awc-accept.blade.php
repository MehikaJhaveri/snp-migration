@extends('layouts.app')
@section('content')
    <div class="container-fluid px-0">
        <!-- Page Header -->
        <div class="px-3">
            <div class="dashborad   d-flex">
                <div class="  dashborad-title">
                    <h1 class="dashboard-heading">Demand Details</h1>
                    <p class="mb-0">User login as a CDPO</p>
                </div>
            </div>
        </div>


        <!-- Main Content -->
        <div class="container-fluid   d-flex justify-content-center px-3 px-lg-4 py-4">
            @if ($errors->any())
                <div>
                    <script>
                        toastr.error("{{ $errors->first() }}");
                    </script>
                </div>
            @endif

            <!-- Form Card -->

            <div class="card-body p-4">
                <h5 class="fw-bold">Accept Demand</h5>

                <form id="awcForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <table class="table table-bordered" id="">
                        <thead>
                            <tr>
                                <th>Sub Lot No.</th>
                                <th>Lot No.</th>
                                <th>Batch No.</th>
                                <th>CDPO</th>
                                <th>AWC</th>
                                <th>H.C.M No. of packets</th>
                                <th>T.H.R No. of packets</th>
                                <th>Recieved Cooked Meal</th>
                                <th>Recieved Take Home Ration</th>
                                <th>Remarks</th>

                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $edit = 0;

                            @endphp

                            @if (!count($cdpo_dispatch))
                                <tr>
                                    <td><select name="lot_no[]" class="form-select ">
                                            @foreach (@$demand->dispatches as $val)
                                                <option value="{{ $val->id }}">L{{ $val->id }}
                                                </option>
                                            @endforeach

                                        </select></td>

                                    <td><select name="batch_no[]" class="form-select ">
                                            @foreach (@$demand->generateBatches as $val)
                                                <option value="{{ $val->id }}">B{{ $val->id }}
                                                </option>
                                            @endforeach

                                        </select></td>

                                    <td><select name="block_id[]" class="form-select">
                                            @foreach (@$demand->demandBlock as $val)
                                                <option value="{{ @$val->block->id }}">{{ @$val->block->block_name }}
                                                </option>
                                            @endforeach

                                        </select></td>
                                    <td>
                                        <select name="awc_ids[]" class="form-select">
                                            @foreach ($demand->demand_awc as $awc)
                                                <option value="{{ @$awc->awc->id }}">{{ @$awc->awc->center_name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </td>

                                    <td>
                                        <div class="input-group">
                                            <input type="text" class="form-control integer" name="hcm_numbers[]"
                                                placeholder="HCM">

                                        </div>
                                    </td>

                                    <td>
                                        <div class="input-group">
                                            <input type="text" class="form-control integer" name="thr_numbers[]"
                                                placeholder="THR">

                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <textarea type="text" class="form-control" name="remark[]" placeholder="Remark"></textarea>

                                        </div>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm removeDispatchAwc">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @else
                                @php

                                    $edit = 1;
                                @endphp
                                @foreach ($cdpo_dispatch as $value)
                                    <tr>
                                        <td>SL{{ $value->id }}</td>
                                        <td>

                                            L{{ @$value->lot_id ?? '-' }}
                                            <input type="hidden" name="dispatches[{{ $loop->index }}][sub_lot_id]"
                                                value="{{ $value->id }}">
                                            <input type="hidden" name="dispatches[{{ $loop->index }}][batch_id]"
                                                value="{{ $value->batch_id }}">
                                            <input type="hidden" name="dispatches[{{ $loop->index }}][lot_id]"
                                                value="{{ $value->lot_id }}">
                                            <input type="hidden" name="dispatches[{{ $loop->index }}][block_id]"
                                                value="{{ $value->block->id }}">
                                            <input type="hidden" name="dispatches[{{ $loop->index }}][awc_ids]"
                                                value="{{ $value->awc->id }}">


                                        </td>

                                        <td>
                                            B{{ $value->batch_id }}
                                        </td>

                                        <td>{{ @$value->block->block_name }}</td>

                                        <td>
                                            {{ @$value->awc->center_name ?? '' }}
                                        </td>

                                        <td>
                                            {{ @$value->recieved_hcm ?? '0' }}
                                        </td>

                                        <td>
                                            {{ @$value->recieved_thr ?? '0' }}
                                        </td>
                                        <td>
                                            @if (@$value->awc_acceptence->recieved_hcm)
                                                {{ @$value->awc_acceptence->recieved_hcm ?? '0' }}
                                            @else
                                                <div class="input-group">
                                                    <input type="text" class="form-control integer" name="hcm_numbers[]"
                                                        placeholder="HCM">

                                                </div>
                                            @endif

                                        </td>

                                        <td>
                                            @if (@$value->awc_acceptence)
                                                {{ @$value->awc_acceptence->recieved_thr ?? '-' }}
                                            @else
                                                <div class="input-group">
                                                    <input type="text" class="form-control integer" name="thr_numbers[]"
                                                        placeholder="THR">

                                                </div>
                                            @endif

                                        </td>
                                        <td>
                                            @if (@$value->awc_acceptence)
                                                {{ @$value->awc_acceptence->remark ?? '-' }}
                                            @else
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="remark[]"
                                                        placeholder="Remark">

                                                </div>
                                            @endif

                                        </td>


                                    </tr>
                                @endforeach
                            @endif


                        </tbody>

                    </table>

                    <input type="hidden" name="demand_id" value="{{ $demand->id }}">

                    @if ($edit && ($demand->status == 'supplier_dispatched' && $userRole == 6))
                        <button type="submit" class="btn btn-success">
                            Dispatch
                        </button>
                    @endif
                </form>
            </div>


        </div>
    </div>

    <style>
        .form-label {
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .select2-container--default .select2-selection--multiple {
            min-height: 38px;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }

        .error-message {
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: block;
        }



        @media (max-width: 1200px) {}

        @media (max-width: 768px) {}
    </style>


    <script>
        const generateBatches = @json($demand->generateBatches);
        const demandBlock = @json($demand->demandBlock);
        const lot_no = @json($demand->dispatches);
        const awc = @json($demand->demand_awc);


        $('#awcForm').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('awc.quantity.accept') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                success: function(response) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'The AWC quantity has been accepted successfully.',
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                    $('#awcModal').modal('hide');
                },
                error: function(xhr) {
                    let response = xhr.responseJSON;
                    $('#submitUploadBtn').prop('disabled', false).html(
                        '<i class="fas fa-upload"></i> Submit');
                    if (xhr.status === 422 && response?.message) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: response.message
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: 'Something went wrong. Please try again.'
                        });
                    }
                }
            });
        });

        $('#awcDispatch').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('demand.cdpo.dispatch') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                success: function(response) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'The AWC quantity has been accepted successfully.',
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });

                },
                error: function(xhr) {
                    let response = xhr.responseJSON;
                    $('#submitUploadBtn').prop('disabled', false).html(
                        '<i class="fas fa-upload"></i> Submit');
                    if (xhr.status === 422 && response?.message) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: response.message
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: 'Something went wrong. Please try again.'
                        });
                    }
                }
            });
        });
    </script>
    <script src="{{ url('js/demand-view.js') }}"></script>
@endsection
