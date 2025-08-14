<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\District;
use App\Models\User;
use App\Models\Awc;
use App\Models\Block;

class DashboardController extends Controller
{
    public function index()
    {

        $data['title'] = 'Dashboard | SNP';
        $data['district_count'] = District::count();
        $data['supervisor_count'] = User::where('role_id', 5)->count();
        $data['awc_count'] = Awc::where('status', 'active')->count();
        $data['block_count'] = Block::count();

        return view('dashboard', $data);
    }
}
