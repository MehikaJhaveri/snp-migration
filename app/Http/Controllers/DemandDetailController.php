<?php

namespace App\Http\Controllers;

use App\Models\CdpoAcceptance;
use App\Models\Demand;
use Illuminate\Http\Request;
use App\Models\CdpoToAwcDispatch;
use App\Http\Requests\CdpoToAwcDispatchRequest;
use App\Http\Requests\StoreAwcAcceptanceRequest;
use App\Http\Requests\StoreAwcDispatchRequest;
use App\Http\Requests\StoreCdpoAcceptanceRequest;
use App\Models\AwcAcceptance;
use App\Models\AwcDistributes;
use App\Models\AwcDistributesPacket;
use App\Models\BeneficeryMasters;
use App\Models\DemandDispatch;
use App\Models\UserDetail;
use Illuminate\Support\Facades\DB;

class DemandDetailController extends Controller
{
    public function demandDetails($id)
    {

        $data['title'] = 'View Demand | SNP';
        $user = auth()->user();

        $data['check_supplier'] = $user->role_id == '7' ? true : false;
        $data['userRole'] = $user->role_id;
        $getUser = UserDetail::whereUserId($user->id)->first();

        $demand = Demand::with(['dispatches' => function ($q) use ($getUser, $user) {
            if (@$getUser->district_id && $user->role_id == '3') {
                $q->where('district_id', $getUser->district_id);
            }
            if (@$getUser->district_id && $user->role_id == '4') {
                $q->where('block_id', $getUser->block_id);
            }
        }])->find($id);

        $data['cdpo_dispatch'] = CdpoToAwcDispatch::with('block', 'awc', 'awc_acceptence')->where('demand_id', $id)->get();

        if (!$demand) {
            abort(403, 'Unauthorized access');
        }
        // Block names as array
        $data['demand'] = $demand;


        if ($user->role_id == 6) {
            return view('demond.awc.awc-accept', $data);
        }

        return view('demond.cdpo.cdpo-accept', $data);
    }
    public function cdpoAcceptQuantity(StoreCdpoAcceptanceRequest $request)
    {

        $demandId = $request->demand_id;
        $userId = \Auth::id();

        foreach ($request->hcm_numbers as $index => $hcmQty) {
            $dispatch = $request->dispatches[$index];

            CdpoAcceptance::create([
                'demand_id'     => $demandId,
                'batch_id'      => $dispatch['batch_id'],
                'block_id'   => $dispatch['block_id'],
                'lot_id'        => $dispatch['lot_id'],
                'created_by'    => $userId,
                'recieved_hcm'  => $hcmQty,
                'recieved_thr'  => $request->thr_numbers[$index] ?? null,
                'remark'        => $request->remark[$index] ?? null,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'CDPO acceptance saved successfully.'
        ]);
    }

    public function cdpoDispatch(CdpoToAwcDispatchRequest $request)
    {
        $data = $request->validated();

        $count = count($data['awc_ids']);

        for ($i = 0; $i < $count; $i++) {
            CdpoToAwcDispatch::create([
                'demand_id'     => $data['demand_id'],
                'batch_id'      => $data['batch_no'][$i],
                'block_id'      => $data['block_id'][$i],
                'lot_id'        => $data['lot_no'][$i],
                'awc_id'        => $data['awc_ids'][$i],
                'recieved_hcm'  => $data['hcm_numbers'][$i],
                'recieved_thr'  => $data['thr_numbers'][$i],
                'remark'        => $data['remark'][$i] ?? null,
                'created_by'    => \Auth::id(),
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Dispatch entries saved successfully.']);
    }

    public function awcAcceptQuantity(StoreAwcAcceptanceRequest $request)
    {

        $demandId = $request->demand_id;
        $userId = \Auth::id();

        foreach ($request->hcm_numbers as $index => $hcmQty) {
            $dispatch = $request->dispatches[$index];

            AwcAcceptance::create([
                'demand_id'     => $demandId,
                'batch_id'      => $dispatch['batch_id'],
                'sub_lot_id'      => $dispatch['sub_lot_id'],
                'block_id'   => $dispatch['block_id'],
                'lot_id'        => $dispatch['lot_id'],
                'awc_id'        => $dispatch['awc_ids'],
                'created_by'    => $userId,
                'recieved_hcm'  => $hcmQty,
                'recieved_thr'  => $request->thr_numbers[$index] ?? null,
                'remark'        => $request->remark[$index] ?? null,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'AWC acceptance saved successfully.'
        ]);
    }

    public function fetchLotAwcData(Request $request)
    {
        $accept = DemandDispatch::where('id', $request->lot_id)
            ->with('block', 'awc')
            ->first();

        // Default blank options
        $batchOption = '<option value=""></option>';
        $blockOption = '<option value=""></option>';
        $awcOption   = '<option value=""></option>';

        if ($accept) {
            if ($accept->batch_id) {
                $batchOption = '<option value="' . $accept->batch_id . '">B' . $accept->batch_id . '</option>';
            }
            if ($accept->block) {
                $blockOption = '<option value="' . $accept->block->id . '">' . $accept->block->block_name . '</option>';
            }

            if ($accept->awc) {
                $awcOption = '<option value="' . $accept->awc->id . '">' . $accept->awc->center_name . '</option>';
            }
        }

        return response()->json([
            'batch_id' => $batchOption,
            'block'    => $blockOption,
            'awc'      => $awcOption,
        ]);
    }
    public function awcDispatchCreate(Request $request, $id)
    {
        $data['cdpo_dispatch'] = [];
        $data['demand_id'] = $id;
        $data['beneficery'] = BeneficeryMasters::get();
        $data['dispatch'] = AwcAcceptance::where("demand_id", $id)->get();
        $awcAcceptance = AwcAcceptance::where("demand_id", $id)
            ->selectRaw('SUM(CAST(recieved_hcm AS UNSIGNED)) as total_hcm, SUM(CAST(recieved_thr AS UNSIGNED)) as total_thr')
            ->first();
        $distributedAmount = AwcDistributesPacket::where("demand_id", $id)
            ->selectRaw('SUM(CAST(hcm_numbers AS UNSIGNED)) as total_hcm, SUM(CAST(thr_numbers AS UNSIGNED)) as total_thr')
            ->first();

        $data['total_hcm'] = (($awcAcceptance->total_hcm ?? 0) - (@$distributedAmount->total_hcm ?? 0));
        $data['total_thr'] = (($awcAcceptance->total_thr ?? 0) - (@$distributedAmount->total_thr ?? 0));


        return view('demond.awc.awc-dispatch', $data);
    }
    public function awcDispatch(StoreAwcDispatchRequest $request)
    {
        // try {
        // DB::beginTransaction();

        $demandId       = $request->input('demand_id');
        $subLotIds      = $request->input('sub_lot_id');
        $beneficiaryIds = $request->input('beneficery_id');
        $thrNumbers     = $request->input('thr_numbers');
        $hcmNumbers     = $request->input('hcm_numbers');
        $packet = AwcDistributesPacket::create([
            'demand_id'      => $demandId,
            'thr_numbers'    => $thrNumbers ?? 0,
            'hcm_numbers'    => $hcmNumbers ?? 0,
        ]);
        foreach ($beneficiaryIds as $index => $beneficiaryId) {
            $subLotId   = $subLotIds[$index] ?? null;



            // Skip if both thr & hcm are zero/null

            \DB::table('awc_distributes')->insert([
                'demand_id'      => $demandId,
                'sub_lot_id'     => $subLotId,
                'beneficiary_id' => $beneficiaryId,
                'packets_id'    => $packet->id ?? 0,

            ]);
        }

        // DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'AWC acceptance saved successfully.'
        ]);
        // } catch (\Exception $e) {
        //     // dd($e);
        //     // DB::rollBack();
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Something went Wrong!'
        //     ]);
        // }
    }

    public function awcDistributeList(Request $request, $id)
    {
        $data['title'] = 'View Demand | SNP';
        $data['demand_id'] = $id;
        $data['distribute'] = AwcDistributes::where('demand_id', $id)->with('beneficery')->get();

        return view('demond.awc.index', $data);
    }
}
