<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('admin.auth.index');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');
        $user = User::where('name', $username)->first();
        if ($user && $user->password === $password) {
            Auth::login($user);
            return redirect()->route('admin_warta');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah.');
        }
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush();
        return redirect()->route('beranda');
    }
}
