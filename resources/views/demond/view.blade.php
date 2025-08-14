@extends('layouts.app')
@section('content')
    <style>
        .uploaded {
            color: green;
        }
    </style>
    <div class="container-fluid px-4 py-3">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h4 class="mb-0">Demand Details</h4>
            </div>
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">From Date</label>
                        <p class="form-control-plaintext">
                            {{ \Carbon\Carbon::parse($demand->from_date)->format('d-m-Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">To Date</label>
                        <p class="form-control-plaintext">
                            {{ \Carbon\Carbon::parse($demand->to_date)->format('d-m-Y') }}</p>
                    </div>
                </div>

                <hr>
                <h5 class="fw-bold">FCI Details</h5>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-bold">FCI Office for FRE</label>
                        <p class="form-control-plaintext"> <label class="badge bg-success mx-1">
                                {{ $demand->fci->name ?? '-' }}</label></p>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Authorization Document</label>
                        @if ($demand->fci_docs)
                            <a href="{{ asset('storage/' . $demand->fci_docs) }}" target="_blank">
                                <label class="btn btn-outline-primary btn-sm upload-icon m-0">
                                    <i class="fas fa-receipt" title="View Docs"></i>
                                </label>
                            </a>
                        @else
                            <p class="form-control-plaintext">N/A</p>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="fw-bold">Quantity of FR</label>
                        <p class="form-control-plaintext"> <label class="badge bg-success mx-1">
                                {{ $demand->quantity ?? '-' }} {{ @$demand->quantityUnit->name ?? '-' }}</label></p>
                    </div>
                </div>
                <hr>
                <h5 class="fw-bold">Supply Details</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Supplier/Vendor</label>
                        <p class="form-control-plaintext"> <label class="badge bg-success mx-1">
                                {{ $demand->supplier->name ?? '-' }}</label></p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Authorization Document</label>
                        @if ($demand->supplier_docs)
                            <a href="{{ asset('storage/' . $demand->supplier_docs) }}" target="_blank">
                                <label class="btn btn-outline-primary btn-sm upload-icon m-0">
                                    <i class="fas fa-receipt" title="View Docs"></i>
                                </label>
                            </a>
                        @else
                            <p class="form-control-plaintext">N/A</p>
                        @endif
                    </div>
                </div>

                <hr>

                <h5 class="fw-bold">Distribution Details</h5>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="fw-bold">DSWO</label>
                        <p class="form-control-plaintext">
                            @foreach (@$demand->district_names as $district)
                                <label class="badge bg-success mx-1">{{ $district }}</label>
                            @endforeach
                        </p>
                    </div>

                    <div class="col-md-12">
                        <label class="fw-bold">CDPO</label>
                        <p class="form-control-plaintext">
                            @foreach (@$demand->block_names as $cdpo)
                                <label class="badge bg-success mx-1">{{ $cdpo }}</label>
                            @endforeach
                        </p>
                    </div>

                    <div class="col-md-12">
                        <label class="fw-bold">Supervisors</label>
                        <p class="form-control-plaintext">
                            @foreach (@$demand->supervisor_names as $sup)
                                <label class="badge bg-success mx-1"> {{ $sup }}</label>
                            @endforeach
                        </p>
                    </div>
                </div>

                <hr>

                <h5 class="fw-bold">AWC Details</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>AWC Name</th>
                            <th>Hot cooked meal</th>
                            <th>Take home ration</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach (@$demand->demand_awc as $awc)
                            <tr>
                                <td>{{ @$awc->awc->center_name }}</td>
                                <td>{{ @$awc->hcm }} {{ @$awc->hcmUnit->name }}</td>

                                <td>{{ @$awc->thr }} {{ @$awc->thrUnit->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($demand->status == 'fci_accepted' && $check_supplier)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3">

                                <button type="button" id="AcceptOrRejected" class="btn btn-success px-4">
                                    <i class="fas fa-handshake me-2 me-1 text-white"></i>
                                    Demand Accept / Reject
                                </button>

                            </div>
                        </div>
                    </div>
                @endif

                @if (
                    (!$demand->dispatch && $check_supplier && $demand->status == 'supplier_accepted') ||
                        ($demand->status == 'supplier_accepted' && count($demand->ingredientSource) < 1 && $check_supplier))
                    <h5 class="fw-bold">Ingredient Details</h5>
                    <form id="ingredientForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <table class="table table-bordered" id="">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Ingredient Name</th>
                                    <th>Price</th>
                                    {{-- <th>Quantity</th> --}}
                                    <th>Unit</th>
                                    <th>Seller Name</th>
                                    <th>Bill</th>
                                    <th>Total</th>
                                    <th>
                                        <button type="button" class="btn btn-success btn-sm" id="addRowBtn">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="ingredientRows">
                                @if (count($demand->ingredientSource))
                                    @foreach ($demand->ingredientSource as $key => $value)
                                        <tr>
                                            <td> <select name="ingredients[0][type]" class="form-select">

                                                    <option {{ $value->type == 'hcm' ? 'selected' : '' }} value="hcm">
                                                        Hot
                                                        Cooked Meal
                                                    </option>
                                                    <option value="thr" {{ $value->type == 'thr' ? 'selected' : '' }}>
                                                        Take
                                                        Home ration
                                                    </option>
                                                </select></td>
                                            <td><input type="hidden" name="ingredients[{{ $key }}][id]"
                                                    value="{{ $value->id }}">
                                                <input type="text" value="{{ $value->name ?? 'NA' }}"
                                                    name="ingredients[{{ $key }}][name]" class="form-control">
                                            </td>
                                            <td><input type="text" value="{{ $value->price ?? 'NA' }}" step="0.01"
                                                    name="ingredients[{{ $key }}][price]"
                                                    class="form-control price integer"></td>

                                            <!-- Quantity with Unit -->
                                            <td>
                                                <div class="input-group">
                                                    <input type="text" step="0.01"
                                                        value="{{ $value->quantity ?? '0' }}"
                                                        name="ingredients[{{ $key }}][quantity]"
                                                        class="form-control quantity integer">
                                                    <select name="ingredients[{{ $key }}][unit_id]"
                                                        class="form-select">
                                                        @foreach ($unit as $val)
                                                            <option {{ @$value->unit->id == $val->id ? 'selected' : '' }}
                                                                value="{{ $val->id }}">{{ $val->name }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                </div>
                                            </td>

                                            <td><input type="text" value="{{ $value->seller_name ?? 'NA' }}"
                                                    name="ingredients[{{ $key }}][seller_name]"
                                                    class="form-control">
                                            </td>
                                            <td> <label class="btn btn-outline-primary btn-sm upload-icon">
                                                    <i class="fas fa-upload" title="Upload Bill"></i>
                                                    <input type="file" name="ingredients[{{ $key }}][bill]"
                                                        accept="image/*,.pdf" class="d-none file-upload">
                                                </label></td>
                                            <td><input type="text" class="form-control total" readonly></td>
                                            <td><button type="button" class="btn btn-danger btn-sm removeRow"><i
                                                        class="fas fa-trash"></i></button></td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td>
                                            <select name="ingredients[0][type]" class="form-select">

                                                <option value="hcm">Hot Cooked Meal
                                                </option>
                                                <option value="thr">Take Home ration
                                                </option>
                                            </select>
                                        </td>
                                        <td><input type="text" name="ingredients[0][name]" class="form-control">
                                        </td>
                                        <td><input type="number" step="0.01" name="ingredients[0][price]"
                                                class="form-control price"></td>

                                        <!-- Quantity with Unit -->
                                        <td>
                                            <div class="input-group">
                                                <input type="number" step="0.01" name="ingredients[0][quantity]"
                                                    class="form-control quantity">
                                                <select name="ingredients[0][unit_id]" class="form-select">
                                                    @foreach ($unit as $val)
                                                        <option value="{{ $val->id }}">{{ $val->name }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>
                                        </td>

                                        <td><input type="text" name="ingredients[0][seller_name]"
                                                class="form-control">
                                        </td>
                                        <td> <label class="btn btn-outline-primary btn-sm upload-icon">
                                                <i class="fas fa-upload" title="Upload Bill"></i>
                                                <input type="file" name="ingredients[0][bill]" accept="image/*,.pdf"
                                                    class="d-none file-upload">
                                            </label></td>
                                        <td><input type="text" class="form-control total" readonly></td>
                                        <td><button type="button" class="btn btn-danger btn-sm removeRow"><i
                                                    class="fas fa-trash"></i></button></td>
                                    </tr>
                                @endif

                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-end"><strong>Grand Total:</strong></td>
                                    <td><input type="text" id="grandTotal" class="form-control" readonly></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>

                        <input type="hidden" name="demand_id" value="{{ $demand->id }}">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                @elseif(count($demand->ingredientSource))
                    <h5 class="fw-bold">Ingredient Details</h5>
                    <table class="table table-bordered" id="">
                        <thead>
                            <tr>
                                <th>Ingredient Name</th>
                                <th>Price</th>
                                {{-- <th>Quantity</th> --}}
                                <th>Unit</th>
                                <th>Seller Name</th>
                                <th>Bill</th>
                                <th>Total</th>

                            </tr>
                        </thead>
                        <tbody id="ingredientRows">
                            @php
                                $grandtotal = 0;
                            @endphp
                            @foreach ($demand->ingredientSource as $value)
                                <tr>
                                    <td>{{ $value->name ?? 'NA' }}</td>
                                    <td>{{ $value->price ?? 'NA' }}</td>
                                    <td>
                                        <div class="input-group">
                                            {{ $value->quantity ?? '0' }} {{ @$value->unit->name ?? '' }}
                                            </select>
                                        </div>
                                    </td>

                                    <td> {{ $value->seller_name ?? 'NA' }}
                                    </td>
                                    <td> <a href="{{ asset('storage/' . $value->bill) }}" target="_blank">
                                            <label class="btn btn-outline-primary btn-sm upload-icon m-0">
                                                <i class="fas fa-receipt" title="View Bill"></i>
                                            </label>
                                        </a>
                                    </td>
                                    <td>{{ $value->price * $value->quantity ?? '0' }}</td>
                                    @php
                                        $grandtotal += $value->price * $value->quantity;
                                    @endphp
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end"><strong>Grand Total:</strong></td>
                                <td>{{ $grandtotal }}</td>

                            </tr>
                        </tfoot>
                    </table>
                @endif

                @if ((count($demand->ingredientSource) && $check_supplier) || count($demand->demandLabReport))
                    <h5 class="fw-bold">Lab Report</h5>
                    <form id="uploadForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <table class="table table-bordered" id="">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Lab Name</th>
                                    <th>Test Date</th>
                                    <th>Report</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>QR</th>
                                    <th>
                                        <button type="button" class="btn btn-success btn-sm" id="addlabRowBtn">
                                            <i class="fas fa-plus"></i>
                                        </button>

                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($demand->demandLabReport))
                                    @foreach ($demand->demandLabReport as $demandLabReport)
                                        <tr>
                                            <td>

                                                {{ @$demandLabReport->type ?? '' }}

                                            </td>
                                            <td>

                                                {{ @$demandLabReport->quantity ?? '' }}


                                            </td>
                                            <td>

                                                {{ @$demandLabReport->lab_name ?? '' }}


                                            </td>
                                            <td>

                                                {{ @$demandLabReport->test_report_date ?? '' }}


                                            </td>
                                            <td>

                                                <a href="{{ asset('storage/' . $demandLabReport->report) }}"
                                                    target="_blank">
                                                    View Lab report
                                                </a>


                                            </td>
                                            <td>

                                                {{ @$demandLabReport->status ?? '' }}


                                            </td>

                                            <td>

                                                {{ @$demandLabReport->remarks ?? '' }}

                                            </td>
                                            <td>
                                                <div id='qrcode'></div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td>
                                            <select name="type[]" class="form-select">
                                                <option {{ $value->type == 'hcm' ? 'selected' : '' }} value="hcm">
                                                    Hot
                                                    Cooked Meal
                                                </option>
                                                <option value="thr" {{ $value->type == 'hcm' ? 'selected' : '' }}>
                                                    Take
                                                    Home ration
                                                </option>
                                            </select>
                                        </td>
                                        <td>

                                            <input type="text" name="quantity[]" class="form-control integer">
                                        </td>
                                        <td>

                                            <input type="text" name="lab_name[]" class="form-control">


                                        </td>
                                        <td>

                                            <input type="date" step="0.01" name="test_report_date[]"
                                                class="form-control">


                                        </td>
                                        <td>

                                            <label class="btn btn-outline-primary btn-sm upload-icon">
                                                <i class="fas fa-upload" title="report"></i>
                                                <input type="file" name="report[]" accept="image/*,.pdf"
                                                    class="d-none file-upload">
                                            </label>


                                        </td>
                                        <td>

                                            <div class="input-group">

                                                <select name="status[]" class="form-select">
                                                    <option value="pass">Passed</option>
                                                    <option value="fail">Failed</option>
                                                </select>
                                            </div>


                                        </td>

                                        <td>

                                            <textarea class="form-control" name="remarks[]" rows="3" id="remark"></textarea>

                                        </td>
                                        <td>
                                            <div id='qrcode'></div>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>

                        </table>
                        @if (!count($demand->demandLabReport) || 1)
                            <input type="hidden" name="demand_id" value="{{ $demand->id }}">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        @endif
                    </form>
                    <br>
                @endif

                @if ((count($demand->demandLabReport) && $check_supplier) || count($demand->generateBatches))
                    <h5 class="fw-bold">Generate Batch</h5>
                    <form id="generateBatch" method="POST" enctype="multipart/form-data">
                        @csrf
                        <table class="table table-bordered" id="">
                            <thead>


                                <tr>

                                    <th>Batch No.</th>

                                    <th>H.C.M No. of packets</th>
                                    <th>H.C.M Manufacturing Date</th>
                                    <th>H.C.M Expiry Date</th>

                                    <th>T.H.R No. of packets</th>
                                    <th>T.H.R Manufacturing Date</th>
                                    <th>T.H.R Expiry Date</th>
                                    <th>Remarks</th>
                                    <th>
                                        <button type="button" class="btn btn-success btn-sm" id="addRowBatch">
                                            <i class="fas fa-plus"></i>
                                        </button>

                                    </th>
                                </tr>
                            </thead>
                            <tbody id="batchRowContainer">
                                @if (count($demand->generateBatches))
                                    @foreach ($demand->generateBatches as $key => $value)
                                        <tr>
                                            <td>

                                                B{{ @$value->id ?? '-' }}
                                            </td>

                                            <td>
                                                @if (count(@$demand->generateBatches))
                                                    {{ @$value->hcm_no_of_pkt ?? '-' }}
                                                @else
                                                    <input type="text" name="hcm_no_of_pkt[]"
                                                        class="form-control integer">
                                                @endif

                                            </td>
                                            <td>
                                                @if (count(@$demand->generateBatches))
                                                    {{ @$value->hcm_manufctr_date ?? '-' }}
                                                @else
                                                    <input type="date" name="hcm_manufctr_date[]"
                                                        class="form-control">
                                                @endif

                                            </td>
                                            <td>
                                                @if (count(@$demand->generateBatches))
                                                    {{ @$value->hcm_expiry_date ?? '-' }}
                                                @else
                                                    <input type="date" name="hcm_expiry_date[]" class="form-control">
                                                @endif

                                            </td>
                                            <td>
                                                @if (count(@$demand->generateBatches))
                                                    {{ @$value->thr_no_of_pkt ?? '-' }}
                                                @else
                                                    <input type="text" name="thr_no_of_pkt[]"
                                                        class="form-control integer">
                                                @endif

                                            </td>
                                            <td>
                                                @if (count(@$demand->generateBatches))
                                                    {{ @$value->thr_manufctr_date ?? '-' }}
                                                @else
                                                    <input type="date" name="thr_manufctr_date[]"
                                                        class="form-control">
                                                @endif

                                            </td>
                                            <td>
                                                @if (count(@$demand->generateBatches))
                                                    {{ @$value->thr_expiry_date ?? '-' }}
                                                @else
                                                    <input type="date" name="thr_expiry_date[]" class="form-control">
                                                @endif

                                            </td>

                                            <td>
                                                @if (count(@$demand->generateBatches))
                                                    {{ @$value->remark ?? '-' }}
                                                @else
                                                    <textarea class="form-control" name="remark[]" rows="3" id="remark"></textarea>
                                                @endif
                                            </td>
                                            <td>


                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td>-</td>
                                        <td><input type="number" name="hcm_no_of_pkt[]" class="form-control integer"
                                                placeholder="e.g. 10"></td>
                                        <td><input type="date" name="hcm_manufctr_date[]" class="form-control"></td>
                                        <td><input type="date" name="hcm_expiry_date[]" class="form-control"></td>
                                        <td><input type="number" name="thr_no_of_pkt[]" class="form-control integer"
                                                placeholder="e.g. 5"></td>
                                        <td><input type="date" name="thr_manufctr_date[]" class="form-control"></td>
                                        <td><input type="date" name="thr_expiry_date[]" class="form-control"></td>
                                        <td><input type="text" name="remark[]" class="form-control"
                                                placeholder="Remark (optional)"></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm removeBatchRow">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>

                        <input type="hidden" name="demand_id" value="{{ $demand->id }}">
                        <button type="submit" id="submitGenerateBatch"
                            class="btn btn-primary {{ $demand->generateBatch ? 'hidden' : '' }}">Submit</button>

                    </form>
                    <br>
                @endif

                @if ((count($demand->generateBatches) && $check_supplier) || count($demand->dispatches))
                    <h5 class="fw-bold">Dispatch</h5>
                    <form id="dispatch" method="POST" enctype="multipart/form-data">
                        @csrf
                        <table class="table table-bordered" id="">
                            <thead>
                                <tr>
                                    <th>Lot No.</th>
                                    <th>Batch No.</th>
                                    <th>CDPO</th>
                                    <th>H.C.M No. of packets</th>
                                    <th>T.H.R No. of packets</th>

                                    <th>Remarks</th>
                                    <th><button type="button" class="btn btn-success btn-sm" id="addRowDispatch">
                                            <i class="fas fa-plus"></i>
                                        </button></th>
                                </tr>
                            </thead>

                            <tbody>
                                @if (count($demand->dispatches))
                                    @foreach ($demand->dispatches as $value)
                                        <tr>
                                            <td>

                                                L{{ @$value->id ?? '-' }}
                                            </td>

                                            <td><select disabled name="batch_no[]" class="form-select ">
                                                    @foreach (@$demand->generateBatches as $val)
                                                        <option {{ $val->id == $value->batch_id ? 'selected' : '' }}
                                                            value="{{ $val->id }}">B{{ $val->id }}
                                                        </option>
                                                    @endforeach

                                                </select></td>

                                            <td><select disabled name="block_id[]" class="form-select">
                                                    @foreach (@$demand->demandBlock as $val)
                                                        <option
                                                            {{ @$val->block->id == @$value->block_id ? 'selected' : '' }}
                                                            value="{{ @$val->block->id }}">{{ @$val->block->block_name }}
                                                        </option>
                                                    @endforeach

                                                </select></td>
                                            <td>
                                                {{ @$value->hcm_no_of_pkt ?? '-' }}
                                            </td>
                                            <td>
                                                {{ @$value->thr_no_of_pkt ?? '-' }}
                                            </td>

                                            <td>
                                                {{ @$value->remark ?? '-' }}
                                            </td>
                                            <td>


                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td>-</td>
                                        <td><select name="batch_no[]" class="form-select select2">
                                                @foreach (@$demand->generateBatches as $val)
                                                    <option value="{{ $val->id }}">{{ $val->id }}
                                                    </option>
                                                @endforeach

                                            </select></td>

                                        <td><select name="block_id[]" class="form-select select2">
                                                @foreach (@$demand->demandBlock as $val)
                                                    <option value="{{ @$val->block->id }}">{{ @$val->block->block_name }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </td>
                                        <td><input type="text" name="hcm_no_of_pkt[]" class="form-control integer"
                                                placeholder="e.g. 10"></td>
                                        <td><input type="text" name="thr_no_of_pkt[]" class="form-control integer"
                                                placeholder="e.g. 5"></td>
                                        <td>
                                            <textarea class="form-control" name="remark[]" rows="3" placeholder="Remark"></textarea>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm removeDispatch">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>

                        </table>

                        <input type="hidden" name="demand_id" value="{{ $demand->id }}">
                        <button type="submit" id="disptach_submit"
                            class="btn btn-primary {{ @$demand->dispatch ? 'hidden' : '' }}">Submit</button>

                    </form>
                @endif


                @if (
                    ($demand->status == 'supplier_dispatched' && $userRole == 4) ||
                        ($demand->status == 'cdpo_accepted' && $userRole == 6))
                    {{-- <button type="button" class="btn btn-success" id="openModalBtn">
                        Accept Quantity
                    </button> --}}
                @endif
            </div>

        </div>
        <br>

        <br>
    </div>
    <script>
        const generateBatches = @json($demand->generateBatches);
        const demandBlock = @json($demand->demandBlock);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script src="{{ url('js/demand-view.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const encodedId = "{{ base64_encode($demand->id) }}";
            const url = `{{ route('QR.view', ['encodedId' => '__id__']) }}`.replace('__id__', encodedId);
            console.log(url);
            const qrcodeElement = document.getElementById('qrcode');
            if (qrcodeElement) {
                new QRCode(qrcodeElement, {
                    text: url,
                    width: 256,
                    height: 256
                });
            }
        });


        $('#dispatch').submit(function(e) {
            e.preventDefault();

            let form = $('#dispatch')[0];
            let formData = new FormData(form);

            $('#submitUploadBtn').prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Uploading...'
            );

            $.ajax({
                url: "{{ route('dispatch') }}",
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,

                success: function(res) {
                    Swal.fire('Success!', 'Dispatched successfully!', 'success').then(() => {
                        window.location.href =
                            "{{ url('snp/demands') }}";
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
        $('#generateBatch').submit(function(e) {
            e.preventDefault();

            let form = $('#generateBatch')[0];
            let formData = new FormData(form);

            $('#submitUploadBtn').prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Uploading...'
            );

            $.ajax({
                url: "{{ route('generate.batch') }}",
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,

                success: function(res) {
                    Swal.fire('Success!', 'Batch Generated successfully!', 'success').then(() => {
                        location.reload();
                    });;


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
        $('#uploadForm').submit(function(e) {
            e.preventDefault();

            let form = $('#uploadForm')[0];
            let formData = new FormData(form);

            $('#submitUploadBtn').prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Uploading...'
            );

            $.ajax({
                url: "{{ route('upload.lab.report') }}",
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,

                success: function(res) {

                    Swal.fire('Success!', 'Lab report uploaded successfully!', 'success').then(() => {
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
        const units = @json($unit);


        function generateUnitOptions() {
            let options = `<option value="">Unit</option>`;
            units.forEach(unit => {

                options += `<option value="${unit.id}" >${unit.name}</option>`;
            });
            return options;
        }

        let rowIndex = $('#ingredientRows tr').length + 1;

        // Function to recalculate row and grand totals
        function calculateTotals() {
            let grandTotal = 0;
            $('#ingredientRows tr').each(function() {
                let price = parseFloat($(this).find('.price').val()) || 0;
                let qty = parseFloat($(this).find('.quantity').val()) || 0;
                let total = price * qty;
                $(this).find('.total').val(total.toFixed(2));
                grandTotal += total;
            });
            $('#grandTotal').val(grandTotal.toFixed(2));
        }

        // Event bindings for price/quantity input changes
        $(document).on('input', '.price, .quantity', function() {
            calculateTotals();
        });
        calculateTotals();
        // Add new row
        $('#addRowBtn').click(function() {
            const newRow = `
                <tr><td><select name="ingredients[${rowIndex}][type]" class="form-select">

                                                <option value="hcm">Hot Cooked Meal
                                                </option>
                                                <option value="thr">Take Home ration
                                                </option>
                                            </select></td>
                    <td><input type="text" name="ingredients[${rowIndex}][name]" class="form-control" ></td>
                    <td><input type="number" step="0.01" name="ingredients[${rowIndex}][price]" class="form-control price" ></td>
                    <td>
                        <div class="input-group">
                            <input type="number" step="0.01" name="ingredients[${rowIndex}][quantity]" class="form-control quantity integer" >
                            <select name="ingredients[${rowIndex}][unit_id]" class="form-select" >
                            ${generateUnitOptions()}
                            </select>
                        </div>
                    </td>
                    <td><input type="text" name="ingredients[${rowIndex}][seller_name]" class="form-control" ></td>
                    <td>
                    <label class="btn btn-outline-primary btn-sm upload-icon">
                        <i class="fas fa-upload"></i>
                        <input type="file" name="ingredients[${rowIndex}][bill]" accept="image/*,.pdf" class="d-none file-upload" >
                    </label>
                </td>

                    <td><input type="text" class="form-control total" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fas fa-trash"></i></button></td>
                </tr>`;

            $('#ingredientRows').append(newRow);
            rowIndex++;
            calculateTotals();
        });

        // Remove row
        $(document).on('click', '.removeRow', function() {
            $(this).closest('tr').remove();
            calculateTotals();
        });

        // Submit form via AJAX
        $('#ingredientForm').submit(function(e) {
            e.preventDefault();

            let form = $('#ingredientForm')[0];
            let formData = new FormData(form);
            console.log(formData);
            $.ajax({
                url: '{{ route('ingredient.store') }}', // Replace with your actual route
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire('Success!', 'Ingredients submitted successfully.', 'success').then(() => {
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
        $(document).on('change', '.file-upload', function() {
            const file = this.files[0];
            if (file) {
                const $icon = $(this).closest('label').find('i');
                // Option 1: change color (recommended)
                $icon.addClass('uploaded'); // Green icon via CSS

                // Option 2: change icon and color using Font Awesome classes
                $icon.removeClass('fa-upload').addClass('fa-check text-success');
            }
        });

        $('#AcceptOrRejected').click(function(e) {
            e.preventDefault();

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
                    $.ajax({
                        url: '{{ route('demandStatus') }}',
                        type: 'POST',
                        data: {
                            id: "{{ $demand->id }}",
                            status: "supplier_accepted",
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
                            $.ajax({
                                url: '{{ route('demandStatus') }}',
                                type: 'POST',
                                data: {
                                    id: "{{ $demand->id }}",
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
                                        location.reload();
                                    });

                                },
                                error: function() {
                                    Swal.fire('Error', 'Something went wrong.',
                                        'error');
                                }
                            });
                        }
                    });
                }
            });
        });
    </script>
    <script>
        // $('#addRowBatch').click(function() {
        //     alert();
        //     let $lastRow = $('#batchRowContainer tr:last');
        //     let $newRow = $lastRow.clone();

        //     // Clear input values
        //     $newRow.find('input, textarea').val('');

        //     $('#batchRowContainer').append($newRow);
        // });
        let batchIndex = 0;

        $('#addRowBatch').on('click', function() {
            $('#submitGenerateBatch').removeClass('hidden');
            const newRow = `
            <tr>
                <td>-</td>
                <td><input type="number" name="hcm_no_of_pkt[]" class="form-control integer" placeholder="e.g. 10"></td>
                <td><input type="date" name="hcm_manufctr_date[]" class="form-control"></td>
                <td><input type="date" name="hcm_expiry_date[]" class="form-control"></td>
                <td><input type="number" name="thr_no_of_pkt[]" class="form-control integer" placeholder="e.g. 5"></td>
                <td><input type="date" name="thr_manufctr_date[]" class="form-control"></td>
                <td><input type="date" name="thr_expiry_date[]" class="form-control"></td>
                <td><input type="text" name="remark[]" class="form-control" placeholder="Remark (optional)"></td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm removeBatchRow">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
            $('#batchRowContainer').append(newRow);
            batchIndex++;
        });
        $(document).on('click', '.removeRowBtn', function() {
            if ($('#batchRowContainer tr').length > 1) {
                $(this).closest('tr').remove();
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Action Denied!',
                    text: 'At least one row is required. You cannot remove the last row.'
                });


            }
        });
    </script>
@endsection
