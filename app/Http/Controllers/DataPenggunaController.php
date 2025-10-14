<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\UserDetail;
use App\Models\Peminjaman;

class DataPenggunaController extends Controller
{
    public function viewdosen(Request $request)
    {
        if (Auth::user()->prodi_id == 1) {
            $user = User::where('name', 'like', "%%%")->orwhere('nim_nip', 'like', "%{$request->keyword}%")
                ->paginate(10);
            $user = User::where('prodi_id', 1)->paginate(10);
            return view('admin.admin-data-pengguna', ['title' => 'Satu MIPA | Data Pengguna', 'breadcrumb' => 'Data Dosen'], compact('user'));
        } else if (Auth::user()->prodi_id == 2) {
            $user = User::where('name', 'like', "%{$request->keyword}%")->orwhere('nim_nip', 'like', "%{$request->keyword}%")
                ->paginate(10);
            $user = User::where('prodi_id', 2)->paginate(10);
            return view('admin.admin-data-pengguna', ['title' => 'Satu MIPA | Data Pengguna', 'breadcrumb' => 'Data Dosen'], compact('user'));
        } else if (Auth::user()->prodi_id == 3 || Auth::user()->prodi_id == 4) {
            $user = User::where('name', 'like', "%{$request->keyword}%")->orwhere('nim_nip', 'like', "%{$request->keyword}%")
                ->paginate(10);
            $user = User::where('prodi_id', 3)->orwhere('prodi_id', 4)->paginate(10);
            return view('admin.admin-data-pengguna', ['title' => 'Satu MIPA | Data Pengguna', 'breadcrumb' => 'Data Dosen'], compact('user'));
        } else if (Auth::user()->prodi_id == 5) {
            $user = User::where('name', 'like', "%{$request->keyword}%")->orwhere('nim_nip', 'like', "%{$request->keyword}%")
                ->paginate(10);
            $user = User::where('prodi_id', 5)->paginate(10);
            return view('admin.admin-data-pengguna', ['title' => 'Satu MIPA | Data Pengguna', 'breadcrumb' => 'Data Dosen'], compact('user'));
        } else if (Auth::user()->prodi_id == 6 || Auth::user()->prodi_id == 7) {
            $user = User::where('name', 'like', "%{$request->keyword}%")->orwhere('nim_nip', 'like', "%{$request->keyword}%")
                ->paginate(10);
            $user = User::where('prodi_id', 6)->orwhere('prodi_id', 7)->paginate(10);
            return view('admin.admin-data-pengguna', ['title' => 'Satu MIPA | Data Pengguna', 'breadcrumb' => 'Data Dosen'], compact('user'));
        } else if (Auth::user()->prodi_id == 8 || Auth::user()->prodi_id == 9) {
            $user = User::where('name', 'like', "%{$request->keyword}%")->orwhere('nim_nip', 'like', "%{$request->keyword}%")
                ->paginate(10);
            $user = User::where('prodi_id', 8)->orwhere('prodi_id', 9)->paginate(10);
            return view('admin.admin-data-pengguna', ['title' => 'Satu MIPA | Data Pengguna', 'breadcrumb' => 'Data Dosen'], compact('user'));
        } else if (Auth::user()->prodi_id == 10) {
            $user = User::where('name', 'like', "%{$request->keyword}%")->orwhere('nim_nip', 'like', "%{$request->keyword}%")
                ->paginate(10);
            $user = User::where('prodi_id', 10)->paginate(10);
            return view('admin.admin-data-pengguna', ['title' => 'Satu MIPA | Data Pengguna', 'breadcrumb' => 'Data Dosen'], compact('user'));
        }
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
                'prodi_id' => Auth::user()->prodi_id,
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
