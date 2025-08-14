<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BeneficeryMasters;
use DB;

class BeneficeryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:beneficery_view')->only(['index', 'show']);
        $this->middleware('permission:beneficery_create')->only(['create', 'store']);
        $this->middleware('permission:beneficery_update')->only(['edit', 'update']);
        $this->middleware('permission:beneficery_delete')->only(['destroy']);
    }
    public function index()
    {
        $data['title'] = 'Beneficery Masters | SNP';
        $data['beneficery'] = BeneficeryMasters::orderBy('id', 'DESC')->get();
        return view('masters.beneficery-masters.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Beneficery Masters | Add';
        return view('masters.beneficery-masters.create', $data);
    }

    public function store(Request $request)
    {
        // $validated = $request->validate([
        //     'state_id' => 'required',
        //     'district_name' => 'required|max:255',
        // ]);

        DB::beginTransaction();
        try {
            BeneficeryMasters::create([
                'name' => $request->name,
                'husband_or_father_name' => $request->husband_name,
                'mobile' => $request->mobile,
                "email" => $request->email,
                'dob'  => $request->dob,
                'beneficery_id' => $request->beneficery_id,
            ]);
            DB::commit();
            return redirect('snp/beneficery-view')->with('success', 'Beneficery created successfully!');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction on error
            // Handle the exception
            return back()->with('error', 'Something went wrong!');
        }
    }
}
