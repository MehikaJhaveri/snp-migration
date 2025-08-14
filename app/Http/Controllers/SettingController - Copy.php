<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteIdentity;
use App\Models\District;
use App\Models\Block;
use App\Models\User;
use Illuminate\Support\Facades\Storage;



class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:settings_view')->only(['index', 'show']);
    }

    public function index()
    {

        $data['title'] = 'Anganwadi | SNP';
        $data['address'] = SiteIdentity::with('district', 'block', 'supervisor')->orderBy('id', 'DESC')->get();
        return view('setting.index', $data);
    }

    public function edit()
    {

        $address = SiteIdentity::latest()->first();
        return view('setting.edit', compact('address'));
    }

    public function update(Request $request)
    {
        // Get the latest or first record
        $address = SiteIdentity::latest()->first();

        if (!$address) {
            return redirect()->back()->with('error', 'No record found to update.');
        }

        // Handle sitelogo upload
        if ($request->hasFile('sitelogo')) {
            if ($address->sitelogo && Storage::exists('public/' . $address->sitelogo)) {
                Storage::delete('public/' . $address->sitelogo);
            }

            $path = $request->file('sitelogo')->store('logos', 'public');
            $address->sitelogo = $path;
        }

        // Handle loginsitelogo upload
        if ($request->hasFile('loginsitelogo')) {
            if ($address->loginsitelogo && Storage::exists('public/' . $address->loginsitelogo)) {
                Storage::delete('public/' . $address->loginsitelogo);
            }

            $path = $request->file('loginsitelogo')->store('logos', 'public');
            $address->loginsitelogo = $path;
        }

        // Update other fields
        $address->address = $request->address;
        $address->header_name = $request->header_name;
        $address->status = $request->status;

        $address->save();

        return redirect()->route('setting.edit')->with('success', 'Site setting updated successfully.');
    }


    
}
