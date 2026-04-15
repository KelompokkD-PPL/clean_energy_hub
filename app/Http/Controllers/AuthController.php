<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // ================= LOGIN =================
    public function showLogin()
    {
        return view('auth.login'); // pastikan folder kecil
    }

    // ================= REGISTER UMKM =================
    public function showRegister()
    {
        return view('register.register');
    }

    public function storeRegister(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'business_location' => 'required|string|max:255',
            'industry_type' => 'required|string|max:255',
            'average_monthly_electricity_usage' => 'required|numeric'
        ]);

        // nanti bisa simpan ke database

        return redirect()->route('login')->with('success', 'Registration successful');
    }

    // ================= REGISTER PROVIDER =================
    public function showRegisterProvider()
    {
        return view('register.provider');
    }

    public function storeProvider(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'business_type' => 'required|array',
            'service_areas' => 'required|array',
            'email' => 'required|email',
            'whatsapp' => 'required',
        ]);

        // nanti bisa simpan ke database

        return redirect()->route('login')->with('success', 'Provider registered successfully');
    }
}