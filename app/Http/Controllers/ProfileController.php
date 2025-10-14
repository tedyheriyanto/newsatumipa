<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Dosen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\UserDetail;
use Illuminate\View\View;
use Yajra\Datatables\Datatables;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function view(Request $request)
    {

        $user = User::where('name', 'like', "%{$request->keyword}%")
            ->orwhere('nim_nip', 'like', "%{$request->keyword}%")
            ->paginate(10);
        // $user = User::join('prodi', 'users.prodi_id', '=', 'prodi.id')
        // ->where('name', 'like', "%{$request->keyword}%")
        // ->orwhere('nim_nip', 'like', "%{$request->keyword}%")
        // ->paginate(10, ['users.*', 'prodi.nama_prodi']);
        // dd($user);
        return view(
            'admin.data_pengguna',
            [
                'title' => 'Satu Mipa | Data Pengguna',
                'breadcrumb' => 'Data Pengguna'
            ],
            compact('user')
        );
    }



    public function create()
    {
        return view('auth.profile', ['title' => 'Satu Mipa | Profile', 'breadcrumb' => 'This Breadcrumb']);
    }
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }


    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function detailUser(Request $request, $id)
    {

        $detail_user = UserDetail::where('user_id', $id)->first();
        $peminjaman = Peminjaman::where('user_id', $id)->get();

        $histori = User::join('user_detail', 'users.id', '=', 'user_detail.user_id')
            ->join('pengembalian', 'users.id', '=', 'pengembalian.users_id')
            ->join('peminjaman', 'users.id', '=', 'peminjaman.user_id')
            ->join('detail_peminjaman', 'peminjaman.id', '=', 'detail_peminjaman.peminjaman_id')
            ->join('aset', 'detail_peminjaman.aset_id', '=', 'aset.id')
            ->join('laboratorium', 'aset.laboratorium_id', '=', 'laboratorium.id')
            ->where('user_detail.user_id', $id)
            ->get(['users.*', 'user_detail.*', 'pengembalian.status', 'peminjaman.tanggal_pinjam', 'detail_peminjaman.jumlah', 'aset.nama_aset', 'laboratorium.nama_lab', 'pengembalian.tanggal_pengembalian']);
        $user = User::find($id);

        return view('admin.detail_data_pengguna', compact('user', 'histori', 'detail_user'));
    }

    public function deletebyAdmin($id)
    {
        $user = User::find($id);
        $user->delete();
        return back()->with('status', 'Berhasil dihapus.');
    }


    public function updatebyAdmin(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'         =>  'required',
            'email'         =>  'required',
            'nim_nip'          =>  'required',
            'status'          =>  'required',
            'prodi'          =>  'required',


        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $_aset = User::find($id);
            $_aset->name = $request->name;
            $_aset->email = $request->email;
            $_aset->nim_nip = $request->nim_nip;
            $_aset->status = $request->status;
            $_aset->prodi_id = $request->prodi;
            $_aset->update();
            return back()->with('status', 'Data berhasil diubah.');
        }
    }

    public function store(Request $request)
    {
        $tambah = User::create(
            [
                'name' => $request->name,
                'email' => $request->email,
                'nim_nip' => $request->nim_nip,
                'password' => $request->password,
                'status' => $request->status,
                'prodi_id' => $request->prodi,
            ]
        );
        $tambah->addRole($request->role);
        return response()->json(['sucess' => 'Product saved successfully.']);
    }

    public function aturpass(Request $request, $id)
    {
        $user = User::where('id', $id)->first();
        $user = User::find($id);
        return view(
            'admin.ubah_password',
            compact('user')
        );
    }

    public function changePasswordSave(Request $request, User $user, $id): RedirectResponse
    {
        Validator::make($request->all(), [
            'new_password' => 'required'


        ]);
        $user = User::find($id);
        $user->password =  Hash::make($request->new_password);
        $user->save();
        return back()->with('success', "Password Berhasil Diubah");
    }
}
