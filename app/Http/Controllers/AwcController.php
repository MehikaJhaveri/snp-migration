<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Awc;
use App\Http\Requests\AwcRequest;
use App\Models\District;
use App\Models\Block;
use App\Models\User;


class AwcController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:awc_view')->only(['index', 'show']);
        $this->middleware('permission:awc_create')->only(['create', 'store']);
        $this->middleware('permission:awc_update')->only(['edit', 'update']);
        $this->middleware('permission:awc_delete')->only(['destroy']);
    }
    public function index()
    {

        $data['title'] = 'Anganwadi | SNP';
        $data['aganwadi'] = Awc::with('district', 'block', 'supervisor')->orderBy('id', 'DESC')->get();

        return view('awc.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Anganwadi | Add';
        $data['districts'] = District::get();
        return view('awc.create', $data);
    }

    public function store(AwcRequest $request)
    {

        $center = Awc::create($request->validated());

        return redirect()->route('awc.index')->with('success', 'AWc added successfully');
    }

    public function edit($id)
    {

        $awc = Awc::findOrFail($id);

        // agar aapko dropdowns chahiye to pass them here
        $districts = District::all();
        $blocks = Block::all();
        $supervisors = User::where('role_id', '5')->get(); // ya apne logic ke according

        return view('awc.edit', compact('awc', 'districts', 'blocks', 'supervisors'));
    }

    public function update(AwcRequest $request, $id)
    {
        $awc = Awc::findOrFail($id);

        $awc->update($request->validated());

        return redirect()->route('awc.index')->with('success', 'AWC updated successfully.');
    }
    public function destroy($id)
    {
        try {
            $awc = Awc::findOrFail($id);
            $awc->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'AWC deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete AWC.'
            ], 500);
        }
    }
}
