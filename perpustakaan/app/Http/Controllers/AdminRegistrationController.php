<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminRegistrationController extends Controller
{
    /**
     * Tampilkan form registrasi admin
     */
    public function create()
    {
        return view('auth.register-admin');
    }

    /**
     * Proses registrasi admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:25'],
            'email' => ['required', 'string', 'email', 'max:25', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('login')->with('status', 'Akun admin berhasil dibuat! Silakan login dengan kredensial yang baru dibuat.');
    }
}
