<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Villege;
class VillegeController extends Controller
{
    public function index(){
        $data['title'] = 'Districts | SNP';
        $data['villeges'] = Villege::get();
        return view('masters.villeges.index', $data);
    }
}
