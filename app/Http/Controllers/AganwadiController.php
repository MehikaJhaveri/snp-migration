<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Anganwadi;
use DB;

class AganwadiController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:awc_workers_view')->only(['index', 'show']);
        $this->middleware('permission:awc_workers_create')->only(['create', 'store']);
        $this->middleware('permission:awc_workers_update')->only(['edit', 'update']);
        $this->middleware('permission:awc_workers_delete')->only(['destroy']);
    }
    public function index()
    {

        $data['title'] = 'Anganwadi | SNP';
        $data['aganwadi'] = Anganwadi::orderBy('id', 'DESC')->get();
        return view('masters.aganwadi-workers.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Anganwadi | Add';
        return view('masters.aganwadi-workers.create', $data);
    }

    public function store(Request $request)
    {
        // $validated = $request->validate([
        //     'state_id' => 'required',
        //     'district_name' => 'required|max:255',
        // ]);

        DB::beginTransaction();
        try {
            Anganwadi::create([
                'name' => $request->name,
                'husband_name' => $request->husband_name,
                'mobile' => $request->mobile,
                "email" => $request->email,
                "age" => $request->age,
                'since_working' => $request->since_working,
                'address' => $request->address,
                'dob'  => $request->dob,

            ]);
            DB::commit();
            return redirect('snp/aganwadi-view')->with('success', 'Anganwadi Workers created successfully!');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction on error
            // Handle the exception
            return back()->with('error', 'Something went wrong!');
        }
    }
}
