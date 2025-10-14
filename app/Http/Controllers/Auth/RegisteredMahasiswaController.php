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


class RegisteredMahasiswaController extends Controller
{
    public function create()
    {
        return view('auth.signup-mahasiswa', ['title' => 'Register Mahasiswa', 'breadcrumb' => 'Register']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'loginname' => ['required'],
            'password' => ['required', Rules\Password::defaults()],
        ]);

        $response = Http::post('https://presensi.untan.ac.id/api/v2/mahasiswa/login-mahasiswa', [
            'nim' => $request->loginname,
            'password' => $request->password
        ]);
        if ($response['CODE'] === 200) {
            $_user = User::create([
                'name' => $response['USER']['nama'],
                'nim_nip' => $request->loginname,
                'status' => "aktif",
                'password' => Hash::make($request->password),
            ]);

            $_user->addRole('mahasiswa');

            Auth::login($_user);
            return redirect('/dashboard');
        } else {
            return back()->with('message', 'Akun siakad tidak valid!');
        }
    }
}
