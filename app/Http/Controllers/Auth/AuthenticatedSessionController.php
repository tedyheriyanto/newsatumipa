<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // return view('auth.login');
        return view('auth.signin', ['title' => 'Satu MIPA | Login', 'breadcrumb' => 'Satu/Login']);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function validasi(Request $request)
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

            return back()->with('success');
        } else {
            return redirect()->with('error', 'Gagal');
        }
    }

    public function validasidosen(Request $request)
    {
        $request->validate([
            'loginname' => ['required'],
            'password' => ['required'],
        ]);
        $response = Http::post('https://presensi.untan.ac.id/api/v1/login-dosen', [
            'nip' => $request->loginname,
            'password' => $request->password
        ]);
        if ($response['CODE'] === 200) {

            return back()->with('success');
        } else {
            return redirect()->with('error', 'Gagal');
        }
    }

    public function berhasil(Request $request)
    {
        $request->validate([
            'loginname' => ['required',],
            'email' => ['email', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', Rules\Password::defaults()],
        ]);
        $response = Http::post('https://presensi.untan.ac.id/api/v2/mahasiswa/login-mahasiswa', [
            'nim' => $request->loginname,
            'password' => $request->password
        ]);

        if ($response['CODE'] === 200) {
            if (substr($request->loginname, 0, 4) === 'H110') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 1,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else if (substr($request->loginname, 0, 4) === 'H105') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 2,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else if (substr($request->loginname, 0, 4) === 'H103') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 3,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else if (substr($request->loginname, 0, 4) === 'H104') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 5,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else if (substr($request->loginname, 0, 4) === 'H102') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 6,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else if (substr($request->loginname, 0, 4) === 'H107') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 7,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else if (substr($request->loginname, 0, 4) === 'H101') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 8,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else if (substr($request->loginname, 0, 4) === 'H109') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 9,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else if (substr($request->loginname, 0, 4) === 'H108') {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 10,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            } else {
                $_user = User::create([
                    'name' => Str::title($response['USER']['nama']),
                    'nim_nip' => $request->loginname,
                    'email' => $request->email,
                    'status' => "Aktif",
                    'password' => Hash::make($request->password),
                    'prodi_id' => 4,
                ]);
                if (Mahasiswa::where('nim', $_user->nim_nip)->exists()) {
                    Mahasiswa::where('nim', $_user->nim_nip)->update(['user_id' => $_user->id, 'prodi_id' => $_user->prodi_id]);
                } else {
                    Mahasiswa::create([
                        'nim' => $_user->nim_nip,
                        'nama_lengkap' => $_user->name,
                        'prodi_id' => $_user->prodi_id,
                        'user_id' => $_user->id,
                    ]);
                }
                $_user->addRole('mahasiswa');
            }
            Auth::login($_user);
            return redirect('/dashboard');
        } else {
            return redirect()->with('error', 'Gagal');
        }
    }

    public function dosen(Request $request)
    {
        $request->validate([
            'loginname' => ['required'],
            'password' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
        ]);


        $response = Http::post('https://presensi.untan.ac.id/api/v1/login-dosen', [
            'nip' => $request->loginname,
            'password' => $request->password
        ]);

        if ($response['CODE'] === 200) {
            $_user = User::create([
                'name' => $response['USER']['nama'] . $response['USER']['gelarblk'],
                'nim_nip' => $request->loginname,
                'email' => $request->email,
                'status' => "Aktif",
                'password' => Hash::make($request->password),
            ]);
            if (Dosen::where('nip_nidk', $_user->nim_nip)->exists()) {
                Dosen::where('nip_nidk', $_user->nim_nip)->update(['user_id' => $_user->id,]);
            } else {
                Dosen::create([
                    'nip_nidk' => $_user->nim_nip,
                    'nama_dosen' => $_user->name,
                    'user_id' => $_user->id,
                ]);
            }
            $dosen = Dosen::where('nip_nidk', $_user->nim_nip)->first();
            if ($dosen) {
                User::where('nim_nip', $_user->nim_nip)->update(['prodi_id' => $dosen->prodi_id]);
            }
            $_user->addRole('dosen');

            Auth::login($_user);
            return redirect('/dashboard');
        } else {
            return redirect()->with('error', 'Gagal');
        }
    }


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
