<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use DB;

class ActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:activity_view')->only(['index', 'show']);
        $this->middleware('permission:activity_create')->only(['create', 'store']);
        $this->middleware('permission:activity_update')->only(['edit', 'update']);
        $this->middleware('permission:activity_delete')->only(['destroy']);
    }
    public function index()
    {
        $data['title'] = 'Activity | SNP';
        $data['activity'] = Activity::orderBy('id', 'DESC')->get();
        return view('activity.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Activity | Add';
        return view('activity.create', $data);
    }

    public function store(Request $request)
    {

        try {
            Activity::create([
                'activity_name' => $request->activity_name,
                'description' => $request->description,

            ]);


            return redirect('snp/activity-view')->with('success', 'Activity created successfully!');
        } catch (\Exception $e) {

            return back()->with('error', 'Something went wrong!');
        }
    }
}
