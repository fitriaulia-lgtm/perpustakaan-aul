<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PetugasRegistrationController extends Controller
{
    /**
     * Tampilkan form registrasi petugas
     */
    public function create()
    {
        return view('auth.register-petugas');
    }

    /**
     * Proses registrasi petugas
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
        ]);

        return redirect()->route('login')->with('status', 'Akun petugas berhasil dibuat! Silakan login dengan kredensial yang baru dibuat.');
    }
}
