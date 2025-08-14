<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Block;
use App\Models\User;
use App\Models\Villege;
use App\Models\Awc;

class BlockController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:project_cdpo_view')->only(['index', 'show']);
        $this->middleware('permission:project_cdpo_create')->only(['create', 'store']);
        $this->middleware('permission:project_cdpo_update')->only(['edit', 'update']);
        $this->middleware('permission:project_cdpo_delete')->only(['destroy']);
    }
    public function index()
    {

        $data['title'] = 'Blocks | SNP';
        $data['blocks'] = Block::with('district')->get();
        return view('masters.blocks.index', $data);
    }

    public function getBlock(Request $request)
    {
        if (!is_array($request->district_ids)) {
            $blocks = Block::where('dst_id', $request->district_ids)

                ->get(['id', 'block_name']);
        } else {
            $blocks = Block::whereIn('dst_id', $request->district_ids)->whereHas('supervisor', function ($q) {
                $q->whereHas('awc');
            })->get(['id', 'block_name']);
        }
        return response()->json($blocks);
    }

    public function getAwc(Request $request)
    {
        if (!is_array($request->supervisors)) {
            $awc = Awc::where('supervisor_id', $request->supervisors)->where('status', 'active')->get(['id', 'center_name']);
        } else {
            $awc = Awc::whereIn('supervisor_id', $request->supervisors)->where('status', 'active')->get(['id', 'center_name']);
        }
        return response()->json($awc);
    }

    public function getSupervisor(Request $request)
    {

        $blocks = User::where('role_id', 5)->whereHas('UserDetail', function ($q) use ($request) {

            if (!is_array($request->blocks_ids)) {
                $q->whereHas('awc');
            }
            $q->whereHas('block', function ($q) use ($request) {

                if (!is_array($request->blocks_ids)) {
                    $q->where('id', $request->blocks_ids);
                } else {
                    $q->whereIn('id', $request->blocks_ids);
                }
            });
        })->get();
        return response()->json($blocks);
    }

    public function getVillage(Request $request)
    {

        $villege = Villege::where('block_id', $request->block_id)->get(['id', 'villege_name']);
        return response()->json($villege);
    }
}
