<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (
            $request->username === 'admin' &&
            $request->password === 'ririnmart123'
        ) {
            Session::regenerate();

            Session::put('admin_login', true);

            return redirect('/dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        Session::forget('admin_login');

        Session::invalidate();
        Session::regenerateToken();

        return redirect('/login')
            ->with('success', 'Berhasil logout!');
    }
}
