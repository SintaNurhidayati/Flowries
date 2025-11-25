<?php
// [file name]: app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cari user atau buat baru jika belum ada
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            // Auto register jika email belum ada
            $user = User::create([
                'name' => explode('@', $request->email)[0],
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'pembeli'
            ]);
        }

        // Check password
        if (Hash::check($request->password, $user->password)) {
            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'user_role' => $user->role
            ]);
            
            return redirect('/')->with('success', 'Login berhasil! Selamat datang di Flowries Bouquets.');
        }

        return back()->with('error', 'Password salah.');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login')->with('success', 'Logout berhasil! Sampai jumpa kembali.');
    }
}