<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Laboratorium;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dataPengguna()
    {
        $users = User::withTrashed()->get();
        $roles = Role::get();
        return view(
            'admin.manajemen_user',
            [
                'title' => 'Manajemen User',
                'breadcrumb' => 'Manajemen User',
                'users' => $users,
                'roles' => $roles
            ]
        );
    }

    public function dataTable()
    {
        $_aset = Aset::all();
        return view(
            'admin.datatable_ex',
            [
                'title' => 'Manajemen User',
                'breadcrumb' => 'Manajemen User',
                '_aset' => $_aset
            ]
        );
    }
}
