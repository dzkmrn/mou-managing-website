<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('api-token')->plainTextToken;

            // Redirect berdasarkan role
            if ($user->hasRole('po')) {
                return redirect()->route('dashboard.po');
            } elseif ($user->hasRole('mitra')) {
                return redirect()->route('survey.main');
            } else {
                return redirect('/login')->with('error', 'Akses ditolak.');
            }
        }

        return response()->json(['message' => 'Login gagal'], 401);
    }

    public function logout(Request $request)
    {
        if ($request->user()) {
            $request->user()->tokens()->delete(); 
        }

        Auth::logout(); 

        return redirect('/login')->with('success', 'Logout berhasil');
    }
}
