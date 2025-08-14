<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteIdentity;
use Auth;

class LoginController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }
        $data['title'] = 'Login | SNP';
        $data['site'] = SiteIdentity::latest()->first();
        return view('login', $data);
    }

    public function login(Request $request)
    {

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'captcha' => 'required'
        ], [
            'captcha.captcha' => 'Captcha did not match. Please try again.'
        ]);
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('snp/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'You have Logout successfully');
    }
}
