@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad   d-flex">
            <div class="  dashborad-title">


                <h1 class="dashboard-heading">AWC Distribute</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>
    <div class="container-fluid px-5 py-4">

        @if ($errors->any())
            <div>
                <script>
                    toastr.error("{{ $errors->first() }}");
                </script>
            </div>
        @endif
        <!-- Form Card -->
        <h5><b>Available Hot Cooked Meal : {{ $total_hcm ?? 0 }}</b></h5>
        <h5><b>Available Take Home Ration : {{ $total_thr ?? 0 }}</b></h5>
        <Br>
        <form id="awcForm" method="POST">
            @csrf
            <div class="bg-white p-4 rounded shadow-sm mt-3">
                <div class="row row-cols-1 row-cols-md-4 g-3">

                    <div class="col-12 col-md-6">
                        <div class="form-group mb-6">
                            <label class=""><strong>Sub Lot No.</strong></label>

                            <select name="sub_lot_id[]" class="form-control select2" multiple>
                                @foreach (@$dispatch as $val)
                                    <option value="{{ $val->sub_lot_id }}">L{{ $val->sub_lot_id }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group mb-6">
                            <label class=""><strong>Beneficiary</strong></label>
                            <select name="beneficery_id[]" class="form-control mt-3 select2" multiple>
                                @foreach (@$beneficery as $val)
                                    <option value="{{ $val->id }}">{{ $val->name }}</option>
                                @endforeach
                            </select>

                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group mb-6">
                            <label class=""><strong>HCM (Packets)</strong></label>
                            <input type="text" class="form-control mt-3 integer" name="hcm_numbers">
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group mb-6">
                            <label class=""><strong>THR (Packets)</strong></label>
                            <input type="text" class="form-control mt-3 integer" name="thr_numbers">
                        </div>
                    </div>
                </div>

                <!-- Add Anganwadi Button -->
                <div class="mt-4">
                    <div class="d-flex gap-2">
                        <input type="hidden" name="demand_id" value="{{ $demand_id }}">

                        <button type="submit" class="btn btn-success">Distribute</button>
                    </div>
                </div>
            </div>
        </form>


    </div>
    <script>
        $('#awcForm').on('submit', function(e) {
            e.preventDefault();

            // Count selected beneficiaries
            let selectedBenificiary = $('select[name="beneficery_id[]"]').val() || [];
            let totalBenificiary = selectedBenificiary.length;

            // Sum total HCM and THR
            let totalHcm = 0;
            $('input[name="hcm_numbers"').each(function() {
                let val = parseInt($(this).val()) || 0;
                totalHcm += val;
            });

            let totalThr = 0;
            $('input[name="thr_numbers"').each(function() {
                let val = parseInt($(this).val()) || 0;
                totalThr += val;
            });

            // Show confirmation popup
            Swal.fire({
                title: 'Are you sure?',
                html: `
            <p>You are about to submit this distributes.</p>
            <p><strong>Total Beneficiary:</strong> ${totalBenificiary}</p>
            <p><strong>Total HCM:</strong> ${totalHcm}</p>
            <p><strong>Total THR:</strong> ${totalThr}</p>
        `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Submit',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with actual submission
                    let formData = new FormData($('#awcForm')[0]);

                    $.ajax({
                        url: "{{ route('awc.dispatch.beneficary') }}",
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
                                text: 'AWC distributed successfully.',
                                icon: 'success'
                            }).then(() => location.reload());
                        },
                        error: function(xhr) {
                            let response = xhr.responseJSON;
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response?.message || 'Something went wrong.'
                            });
                        }
                    });
                }
            });
        });
    </script>
@endsection
