<?php

namespace App\View\Components\Menu;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;

class SidebarGeneral extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        if (Auth::user()->hasRole('dosen') & Auth::user()->hasRole('kaprodi')) {
            return view('components.menu.sidebar-general-dosen-kaprodi');
        } elseif (Auth::user()->hasRole('mahasiswa')) {
            return view('components.menu.sidebar-general-mahasiswa');
        } elseif (Auth::user()->hasRole('kabag')) {
            return view('components.menu.sidebar-general-kabag');
        } else if (Auth::user()->hasRole('wadek')) {
            return view('components.menu.sidebar-general-wadek');
        } else if (Auth::user()->hasRole('operator-akademik')) {
            return view('components.menu.sidebar-general-operator-akademik');
        } else if (Auth::user()->hasRole('superadministrator')) {
            return view('components.menu.superadministrator-vertical-menu');
        } else if (Auth::user()->hasRole('administrator')) {
            return view('components.menu.admin-vertical-menu');
        } else if (Auth::user()->hasRole('tata-usaha')) {
            return view('components.menu.vertical-menu-tata-usaha');
        } else if (Auth::user()->hasRole('dosen')) {
            return view('components.menu.sidebar-general-dosen ');
        }
    }
}
