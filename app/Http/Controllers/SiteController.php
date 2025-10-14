<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SiteController extends Controller
{

    public function dashboard()
    {
        return view('site.dashboard', ['title' => 'Dashboard', 'breadcrumb' => 'Dashboard']);
    }

    public function reset()
    {
        return view('site.empty');
    }

    public function simple() : View {
        
        return view('site.simple',[
            'title' => 'Satu Mipa | Data Pengguna',
            'breadcrumb' => 'Data Pengguna'
        ]);
    }

}
