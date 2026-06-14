<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function proseslogin(Request $request)
    {
        if (Auth::guard('karyawan')->attempt([
            'nik' => $request->nik,
            'password' => $request->password
        ])) {

            return redirect('/dashboard');

        } else {

            return redirect('/')->with('warning', 'NIK atau Password Salah');
        }
    }

   public function proseslogout()
{
    if (Auth::guard('karyawan')->check()) {
        Auth::guard('karyawan')->logout();
        return redirect('/');
    }

    return redirect('/');
}

public function proseslogoutadmin()
{
    if (Auth::guard('web')->check()) {
        Auth::guard('web')->logout();
        return redirect('/panel');
    }

    return redirect('/panel');
}

 

     public function prosesloginadmin(Request $request)
    {
        if (Auth::guard('web')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {

            return redirect('/panel/dashboardadmin');

        } else {

            return redirect('/panel')->with(['warning' => 'Username atau Password Salah']);
        }
    }
}