<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Http;
use App\Models\Role;

class RegisteredDosenController extends Controller
{
    public function create()
    {
        return view('auth.signup-dosen', ['title' => 'Register Dosen', 'breadcrumb' => 'Register']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim_nip' => ['required', 'unique:' . User::class],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $response = Http::post('https://presensi.untan.ac.id/api/v1/login-dosen', [
            'nip' => $request->nim_nip,
            'password' => $request->password
        ]);

        if ($response['CODE'] === 200) {
            $_user = User::create([
                'name' => $response['USER']['nama'],
                'nim_nip' => $request->nim_nip,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $_user->addRole('dosen');

            Auth::login($_user);
            return redirect('/dashboard');
        } else {
            return back()->with('message', 'Akun siakad tidak valid!');
        }
    }
}
