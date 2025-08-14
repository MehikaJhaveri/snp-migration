<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Demand;
use App\Models\District;
use App\Models\User;
use App\Models\Activity;
use App\Models\Unit;
use App\Models\FCI;
use App\Models\DemandAwc;
use App\Models\DemandStatus;
use App\Models\DemandIngredientSource;
use App\Http\Requests\DemandRequest;
use App\Exports\DemandExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\DemandLabReport;
use App\Models\DemandBatch;
use App\Models\UserDetail;
use App\Models\DemandDispatch;
use App\Http\Requests\StoreDemandLabReportRequest;
use App\Http\Requests\GenerateBatchRequest;
use App\Http\Requests\DispatchRequest;
use App\Http\Requests\StoreAcceptDemandAwcQuantityRequest;
use App\Http\Requests\StoreIngredientRequest;
use App\Models\AcceptDemandAwcQuantity;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class DemondController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:demand_create')->only(['create', 'store']);
        $this->middleware('permission:demand_update')->only(['edit', 'update']);
        $this->middleware('permission:demand_delete')->only(['destroy']);
        $this->middleware('permission:demand_view')->only(['index', 'show']);
    }
    public function index()
    {

        $data['title'] = 'View Demand | SNP';
        $user = auth()->user();
        $getUser = UserDetail::whereUserId($user->id)->first();

        $data['role_id'] = $user->role_id;

        $query = Demand::with('supplier', 'fci', 'demandStatus', 'supervisor', 'demandBlock.block', 'demandDistrict.district')->withExists(['ingredientSource', 'demandLabReport']);

        if ($user->role_id == '5') {

            $query->whereHas('supervisor', function ($q) use ($user) {

                $q->where('supervisor_id', $user->id);
            });
        } else if ($user->role_id == '7') {
            $query->where(['supplier_id' => $user->id]);
        } else if ($user->role_id == '8') {

            $query->where('fci_id', $user->id);
        } else if ($user->role_id == '3') {

            $query->whereHas('demandDistrict', function ($q) use ($getUser) {
                $q->where('district_id', $getUser->district_id);
            });
        } else if ($user->role_id == '4') {

            $query->whereHas('demandBlock', function ($q) use ($getUser) {
                $q->where('block_id', $getUser->block_id);
            });
        }

        $data['demonds'] = $query->get()->map(function ($demand) {
            // Block names
            $blockNames = $demand->demandBlock->pluck('block.block_name')->filter()->toArray();
            $demand->block_names = implode(', ', $blockNames);
            $districtNames = $demand->demandDistrict->pluck('district.district_name')->filter()->toArray();
            $demand->district_names = implode(', ', $districtNames);

            $supervisorNames = collect($demand->supervisor)->pluck('name')->filter()->toArray();
            $demand->supervisor_names = implode(', ', $supervisorNames);
            return $demand;
        });



        return view('demond.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Demand | SNP';
        $data['districts'] = District::get();
        $data['activity'] = Activity::get();
        $data['supplier'] = User::whereRoleId('7')->get();
        $data['fci'] = User::where('role_id', 8)->get();
        $data['unit'] = Unit::get();
        return view('demond.create', $data);
    }

    public function store(DemandRequest $request)
    {
        $fciPath = null;
        $supplierPath = null;
        // dd(config('filesystems.default'));

        if ($request->hasFile('fci_docs')) {
            $fciPath = $request->file('fci_docs')->store('uploads/fci_docs', 'public');
        }

        if ($request->hasFile('supplier_docs')) {
            $supplierPath = $request->file('supplier_docs')->store('uploads/supplier_docs', 'public');
        }


        $demand = Demand::create([
            'from_date'      => date('Y-m-d', strtotime($request->from_date)),
            'to_date'        => date('Y-m-d', strtotime($request->to_date)),
            'fci_id'            => $request->fci_id,
            'quantity'       => $request->quantity,
            'fci_docs'       => $fciPath,
            'supplier_docs'  => $supplierPath,
            'supplier_id'    => $request->supplier_id,
            'quantity_unit'    => $request->quantity_unit,

        ]);
        DemandStatus::create([
            'demand_id'      => $demand->id,
            'created_by'        => auth()->user()->id,
            'status'  => 'demand_generated',
        ]);
        if ($request->has('selected_districts')) {
            $demand->districts()->sync($request->selected_districts);
        }
        if ($request->has('CDPO')) {
            $demand->blocks()->sync($request->CDPO);
        }
        if ($request->has('supervisor_id')) {
            $demand->supervisor()->sync($request->supervisor_id);
        }
        foreach ($request->awc_ids as $i => $awcId) {
            DemandAwc::create([
                'demand_id'   => $demand->id,
                'awc_id'      => $awcId,
                'hcm'  => $request->hcm_numbers[$i],
                'hcm_unit'    => $request->hcm_units[$i],
                'thr'  => $request->thr_numbers[$i],
                'thr_unit'    => $request->thr_units[$i],
            ]);
        }
        $users = User::whereIn('id', [$request->fci_id, $request->supplier_id])->get();
        foreach ($users as $value) {

            SendEmail([
                'email' => $value->email,
                'logo_url' => 'https://snp-thr.eighteenpixels.in/storage/logos/CfkBxp0Fiz1EVMgPveEYFtHF5dX0kwvKDZQKj5uS.png',
                'demand_id' => $demand->id + 1000,
                'subject' => "Demand Generated - ID " . $demand->id + 1000,
                'template_name' => "demand_genrate"
            ]);
        }


        return response()->json([
            'status' => true,
            'message' => 'Demand created successfully'
        ], 200);
    }
    public function edit(Demand $demand, $id)
    {

        return view('demond.edit', [
            'demand' => $demand->where('id', $id)->first(),
            'districts' => District::all(),
            'fci' => FCI::all(),
            'supplier' =>  User::whereRoleId('7')->get()
        ]);
    }
    public function update(DemandRequest $request, Demand $demand)
    {
        // Handle file uploads
        $fciPath = $demand->fci_docs;
        $supplierPath = $demand->supplier_docs;

        if ($request->hasFile('fci_docs')) {
            $fciPath = $request->file('fci_docs')->store('uploads/fci_docs', 'public');
        }

        if ($request->hasFile('supplier_docs')) {
            $supplierPath = $request->file('supplier_docs')->store('uploads/supplier_docs', 'public');
        }

        // Update main demand record
        $demand->update([
            'from_date'      => date('Y-m-d', strtotime($request->from_date)),
            'to_date'        => date('Y-m-d', strtotime($request->to_date)),
            'fci_id'         => $request->fci_id,
            'quantity'       => $request->quantity,
            'hcm_number'     => $request->hcm_number,
            'thr_number'     => $request->thr_number,
            'fci_docs'       => $fciPath,
            'supplier_docs'  => $supplierPath,
            'supplier_id'    => $request->supplier_id,
            'quantity_unit'  => $request->quantity_unit,
            'hcm_unit'       => $request->hcm_unit,
            'thr_unit'       => $request->thr_unit,
        ]);

        // Sync relationships
        $demand->districts()->sync($request->selected_districts ?? []);
        $demand->blocks()->sync($request->CDPO ?? []);
        $demand->supervisor()->sync($request->supervisor_id ?? []);
        $demand->awc()->sync($request->awc ?? []);

        return response()->json([
            'status' => true,
            'message' => 'Demand updated successfully'
        ], 200);
    }



    public function destroy($roleId)
    {
        $role =  Demand::find($roleId);
        $role->delete();
        return redirect('snp/demonds')->with('success', 'Demond deleted successfully');
    }
    public function exportDemandExcel()
    {
        return Excel::download(new DemandExport, 'demands.xlsx');
    }

    public function view($id)
    {

        $data['title'] = 'View Demand | SNP';
        $user = auth()->user();

        $data['check_supplier'] = $user->role_id == '7' ? true : false;
        $data['userRole'] = $user->role_id;
        $getUser = UserDetail::whereUserId($user->id)->first();
        $query = Demand::with([
            'supplier',
            'supervisor' => function ($q) use ($getUser, $user) {
                $q->whereHas('UserDetail', function ($q2) use ($getUser, $user) {
                    if (@$getUser->district_id && $user->role_id == '3') {
                        $q2->where('district_id', $getUser->district_id);
                    }
                    if (@$getUser->district_id && $user->role_id == '4') {
                        $q2->where('block_id', $getUser->block_id);
                    }
                });
            },
            'demandBlock.block' => function ($q) use ($getUser, $user) {
                if (@$getUser->district_id && $user->role_id == '3') {
                    $q->where('dst_id', $getUser->district_id);
                }
                if (@$getUser->district_id && $user->role_id == '4') {
                    $q->where('id', $getUser->block_id);
                }
            },
            'demandDistrict' => function ($q) use ($getUser, $user) {
                if (@$getUser->district_id && in_array($user->role_id, ['3', '4'])) {
                    $q->where('district_id', $getUser->district_id);
                }
            },
            'fci',
            'quantityUnit',
            'demandLabReport',
            'generateBatches',
            'dispatches' => function ($q) use ($getUser, $user) {
                if (@$getUser->district_id && $user->role_id == '3') {
                    $q->where('district_id', $getUser->district_id);
                }
                if (@$getUser->district_id && $user->role_id == '4') {
                    $q->where('block_id', $getUser->block_id);
                }
            },
            'ingredientSource' => function ($q) {
                $q->with('unit');
            },
            'demand_awc' => function ($q) use ($getUser, $user) {
                $q->whereHas('awc', function ($q2) use ($getUser, $user) {
                    if (@$getUser->district_id && in_array($user->role_id, ['3', '4'])) {
                        $q2->where('district_id', $getUser->district_id);
                    }
                })->with(['demand', 'awc', 'hcmUnit', 'thrUnit']);
            }
        ]);
        if ($user->role_id == '5') {
            $query->whereHas('supervisor', function ($q) use ($user) {
                $q->where('supervisor_id', $user->id);
            });
        } elseif ($user->role_id == '7') {
            $query->where('supplier_id', $user->id);
        } else if ($user->role_id == '3') {

            $query->whereHas('demandDistrict', function ($q) use ($getUser) {
                $q->where('district_id', $getUser->district_id);
            });
        } else if ($user->role_id == '4') {

            $query->whereHas('demandBlock', function ($q) use ($getUser) {
                $q->where('block_id', $getUser->block_id);
            });
        }

        $demand = $query->find($id);
        // dd($demand->toArray());
        if (!$demand) {
            abort(403, 'Unauthorized access');
        }
        // Block names as array
        $demand->block_names = $demand->demandBlock->pluck('block.block_name')->filter()->values()->toArray();

        // District names as array
        $demand->district_names = $demand->demandDistrict->pluck('district.district_name')->filter()->values()->toArray();

        // Supervisor names as array
        $demand->supervisor_names = collect($demand->supervisor)->pluck('name')->filter()->values()->toArray();

        $data['demand'] = $demand;
        $data['unit'] = Unit::get();
        // dd($data['demand']->toArray());
        return view('demond.view', $data);
    }
    public function updateStatus(Request $request)
    {
        DemandStatus::create([
            'demand_id'      => $request->id,
            'reason' => $request->reason ?? '',
            'created_by'        => auth()->user()->id,
            'status'  => $request->status,
        ]);
        Demand::where(['id' => $request->id])->update(['status'  => $request->status]);

        $demand = Demand::where(['id' => $request->id])->first();

        $user = User::where('id', $demand->supplier_id)->first();

        $role = auth()->user()->role->name;
        $status = $request->status ? ucwords(str_replace('_', ' ', $request->status)) : '';
        SendEmail([
            'email' => $user->email,
            'logo_url' => 'https://snp-thr.eighteenpixels.in/storage/logos/CfkBxp0Fiz1EVMgPveEYFtHF5dX0kwvKDZQKj5uS.png',
            'demand_id' => $demand->id + 1000,
            'subject' => "Demand " .  $status . " by " . $role,
            'status' => $status,
            'role' =>  $role,
            'template_name' => "demandAccept"
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Demand status updated successfully'
        ], 200);
    }
    public function ingredientsStore(StoreIngredientRequest $request)
    {
        $ids = collect($request->ingredients)
            ->pluck('id')
            ->filter()
            ->values()
            ->toArray();

        if (count($ids) > 0) {
            DemandIngredientSource::where(['demand_id' => $request['demand_id']])->whereNotIn('id', $ids)->delete();
        }

        foreach ($request->ingredients as $index => $value) {
            $billFile = $request->file("ingredients.$index.bill");
            if (@$value['id']) {

                $insert = [
                    "name" => $value['name'],
                    "price" => $value['price'],
                    "quantity" => $value['quantity'],
                    "unit_id" => $value['unit_id'],
                    "seller_name" => $value['seller_name'],
                    "type" => $value['type'],

                    'demand_id' => $request['demand_id'],
                    'created_by' => auth()->user()->id
                ];

                if ($billFile) {
                    $insert['bill'] = $billFile ? $billFile->store('uploads/bill', 'public') : '';
                }
                DemandIngredientSource::where(['id' => $value['id']])->update($insert);
            } else {

                $insert = [
                    "name" => $value['name'],
                    "price" => $value['price'],
                    "quantity" => $value['quantity'],
                    "unit_id" => $value['unit_id'],
                    "type" => @$value['type'],
                    "seller_name" => $value['seller_name'],
                    "bill" => $billFile ? $billFile->store('uploads/bill', 'public') : '',
                    'demand_id' => $request['demand_id'],
                    'created_by' => auth()->user()->id
                ];

                DemandIngredientSource::create($insert);
            }
        }
    }

    public function uploadLabReport(StoreDemandLabReportRequest $request)
    {
        $data = $request->validated();
        // dd($request->all());

        // if ($request->hasFile('report')) {
        //     $data['report'] = $request->file('report')->store('uploads/lab_reports', 'public');
        // }

        foreach ($request->type as $key => $value) {
            $billFile = $request->file("report.@$key");
            $insert = [
                "type" => @$value,

                "quantity" => @$request->quantity[$key],

                "lab_name" => @$request->lab_name[$key],
                "test_report_date" => @$request->test_report_date[$key],

                "status" => @$request->status[$key],

                "remarks" => @$request->remarks[$key],
                "report" => $billFile ? $billFile->store('uploads/lab_reports', 'public') : '',
                'demand_id' => @$request->demand_id,

            ];

            $report = DemandLabReport::create($insert);
        }




        return response()->json([
            'success' => true,
            'message' => 'Lab report uploaded successfully.',
            'data' => $report
        ]);
    }
    public function viewLabReport(Request $request)
    {

        $report = DemandLabReport::where(['demand_id' => $request->demand_id])->first();

        return response()->json([
            'success' => true,
            'message' => 'Lab report fetched successfully.',
            'data' => $report
        ]);
    }
    public function generateBatch(GenerateBatchRequest $request)
    {
        $data = $request->validated();
        $createdBy = auth()->id();

        $count = count($data['hcm_no_of_pkt']);
        $batchRecords = [];

        for ($i = 0; $i < $count; $i++) {
            $batchRecords[] = DemandBatch::create([
                'demand_id'         => $data['demand_id'],
                'hcm_no_of_pkt'     => $data['hcm_no_of_pkt'][$i],
                'hcm_manufctr_date' => date('Y-m-d', strtotime($data['hcm_manufctr_date'][$i])) ?? null,
                'hcm_expiry_date'   => date('Y-m-d', strtotime($data['hcm_expiry_date'][$i])) ?? null,
                'thr_no_of_pkt'     => $data['thr_no_of_pkt'][$i],
                'thr_manufctr_date' => date('Y-m-d', strtotime($data['thr_manufctr_date'][$i])) ?? null,
                'thr_expiry_date'   => date('Y-m-d', strtotime($data['thr_expiry_date'][$i])) ?? null,
                'remark'            => $data['remark'][$i] ?? null,
                'created_by'        => $createdBy,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Batch records created successfully.',
            'data'    => $batchRecords
        ]);
    }

    public function demandDispatch(DispatchRequest $request)
    {
        $data = $request->validated();
        // dd(">>>>>>>>");
        $dispatches = [];
        foreach ($data['batch_no'] as $index => $batchId) {
            $dispatches[] = [
                'demand_id'       => $data['demand_id'],
                'batch_id'        => $batchId,
                'block_id'        => $data['block_id'][$index],
                'hcm_no_of_pkt'   => $data['hcm_no_of_pkt'][$index],
                'thr_no_of_pkt'   => $data['thr_no_of_pkt'][$index],
                'remark'          => $data['remark'][$index] ?? null,
                'created_by'      => auth()->id(),
                'created_at'      => now(),
                'updated_at'      => now(),
            ];
        }

        DemandDispatch::insert($dispatches);
        Demand::where('id', $data['demand_id'])->update(['status' => 'supplier_dispatched']);

        return response()->json([
            'success' => true,
            'message' => 'Demand dispatched successfully.',
            'data'    => $dispatches,
        ]);
    }

    public function demandQRView($id)
    {
        $data['demand'] = Demand::with([
            'supplier' => function ($q) {
                $q->with(['userDetail.block', 'userDetail.district']);
            },
            'supervisor',
            // 'demandBlock.block',
            // 'demandDistrict',
            'fci',

            'demandLabReport',
            'generateBatch',
            // 'dispatch',
            // 'ingredientSource' => function ($q) {
            //     $q->with('unit');
            // },

        ])->find(base64_decode($id));

        return view('demond.demandDetails', $data);
    }
    public function demandQuantityAccept(StoreAcceptDemandAwcQuantityRequest $request)
    {
        $user = auth()->user();
        if (!in_array($user->role_id, ['4', '6'])) {
            abort(403, 'Unauthorized access');
        }
        $awcIds = $request->input('awc_ids');
        $hcmNumbers = $request->input('hcm_numbers');
        $hcmUnits = $request->input('hcm_units');
        $thrNumbers = $request->input('thr_numbers');
        $thrUnits = $request->input('thr_units');
        $demandId = $request->input('demand_id'); // pass it as hidden input if needed
        $demandAwcId = $request->input('demand_awc_id'); // optional, if relevant
        $remark = $request->input('remark'); // optional, if relevant
        dd($awcIds);
        foreach ($awcIds as $index => $awcId) {
            dd([
                'demand_id'     => $demandId[$index],
                'awc_id'        => $awcId,
                'demand_awc_id' => $demandAwcId[$index] ?? null,
                'created_by'    => auth()->id(),
                'hcm'           => $hcmNumbers[$index] ?? null,
                'hcm_unit'      => $hcmUnits[$index] ?? null,
                'thr'           => $thrNumbers[$index] ?? null,
                'thr_unit'      => $thrUnits[$index] ?? null,
                'status'        => 'accepted', // or whatever default you need
                'remark'        => $remark[$index],
            ]);
        }

        if ($user->role_id == 4) {
            $status = "cdpo_accepted";
        } elseif ($user->role_id == 6) {
            $status = "awc_accepted";
        }
        Demand::where(['id' => @$demandId[0]])->update(['status' => $status]);
        return response()->json(['message' => 'Data saved successfully']);
    }
}
