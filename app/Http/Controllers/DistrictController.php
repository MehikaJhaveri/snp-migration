<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;
use App\Models\District;
use DB;

class DistrictController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:district_view')->only(['index', 'show']);
        $this->middleware('permission:district_create')->only(['create', 'store']);
        $this->middleware('permission:district_update')->only(['edit', 'update']);
        $this->middleware('permission:district_delete')->only(['destroy']);
    }



    public function index()
    {

        $data['title'] = 'Districts | SNP';
        $data['district'] = District::orderBy('district_name', 'ASC')->get();
        return view('masters.districts.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Districts | Add';
        $data['states'] = State::get();
        return view('masters.districts.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'state_id' => 'required',
            'district_name' => 'required|max:255|unique:districts',
        ]);
        DB::beginTransaction();
        try {

            District::create([
                'state_id' => $request->state_id,
                'district_code' => $request->district_code,
                'district_name' => $request->district_name
            ]);
            DB::commit();
            return redirect('snp/district-view')->with('success', 'District created successfully!');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction on error
            // Handle the exception
            return back()->with('error', 'Something went wrong!');
        }
    }
}
