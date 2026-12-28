{{--

/**
*
* Created a new component <x-menu.vertical-menu/>.
*
*/

--}}

<div class="sidebar-wrapper sidebar-theme">

    <nav id="sidebar">

        <div class="navbar-nav theme-brand flex-row  text-center">
            <div class="nav-logo">
                <div class="nav-item theme-logo">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ Vite::asset('resources/images/logo.svg') }}" class="navbar-logo logo-dark" alt="logo">
                        <img src="{{ Vite::asset('resources/images/logo2.svg') }}" class="navbar-logo logo-light" alt="logo">
                    </a>
                </div>
                <div class="nav-item theme-text">
                    <a href="{{ route('dashboard') }}" class="nav-link"> SATUMIPA </a>
                </div>
            </div>
            <div class="nav-item sidebar-toggle">
                <div class="btn-toggle sidebarCollapse">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevrons-left">
                        <polyline points="11 17 6 12 11 7"></polyline>
                        <polyline points="18 17 13 12 18 7"></polyline>
                    </svg>
                </div>
            </div>
        </div>
        <div class="shadow-bottom"></div>
        <ul class="list-unstyled menu-categories" id="accordionExample">
            <li class="menu {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Dashboard:mhs</span>
                    </div>
                </a>
            </li>

            <li class="menu {{ Request::routeIs('mahasiswa.pengumuman') ? 'active' : '' }}">
                <a href="{{route(('mahasiswa.pengumuman'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="-0.5 -0.5 14 14">
                            <g id="annoncement-megaphone">
                                <path id="Vector" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="m6.668665714285714 3.479199285714286 3.5821128571428575 6.204315" stroke-width="1"></path>
                                <path id="Vector_2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="m10.063207142857143 9.357585714285715 -8.830231428571429 2.0503785714285714 -0.565565 -0.9796428571428571 6.190822857142858 -6.621995714285714" stroke-width="1"></path>
                                <path id="Vector_3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="m3.1538742857142856 10.961414285714287 0.4862278571428572 0.8421214285714287c0.17639142857142856 0.30234285714285714 0.46565071428571425 0.5222285714285715 0.8041521428571429 0.6112785714285714 0.3384921428571429 0.08895714285714286 0.6984992857142857 0.039928571428571424 1.0008142857142859 -0.1365 0.3023242857142857 -0.17633571428571432 0.5221914285714285 -0.46558571428571427 0.6112321428571429 -0.8041428571428572 0.08904071428571429 -0.3384642857142857 0.039975 -0.6984714285714286 -0.13641642857142858 -1.0008142857142859l-0.07787000000000001 -0.13482857142857144" stroke-width="1"></path>
                                <path id="Vector 591" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M6.9122578571428575 1.705767142857143V0.5418177142857143" stroke-width="1"></path>
                                <path id="Vector 602" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="m11.37175 6.165389285714285 1.1639642857142858 0" stroke-width="1"></path>
                                <path id="Vector 603" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="m1.289535 6.165389285714285 1.1639457142857144 0" stroke-width="1"></path>
                                <path id="Vector 605" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="m2.9353442857142857 2.1889214285714287 0.8230392857142858 0.8230392857142858" stroke-width="1"></path>
                                <path id="Vector 600" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="m10.065714285714286 3.011849285714286 0.8229928571428572 -0.8230392857142858" stroke-width="1"></path>
                            </g>
                        </svg>
                        <span>Pengumuman</span>
                    </div>
                </a>
            </li>

            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>Laboratorium</span></div>
            </li>
            <li class="menu {{ Request::routeIs('mahasiswa.manajemen_aset') ? 'active' : '' }}">
                <a href="{{ route('mahasiswa.manajemen_aset') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-archive">
                            <polyline points="21 8 21 21 3 21 3 8"></polyline>
                            <rect x="1" y="3" width="22" height="5"></rect>
                            <line x1="10" y1="12" x2="14" y2="12"></line>
                        </svg>
                        <span>Peminjaman Aset</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('mahasiswa.manajemen_keranjang') ? 'active' : '' }}">
                <a href="{{ route('mahasiswa.manajemen_keranjang') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <span>Keranjang Pinjam</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('mahasiswa.manajemen_peminjaman') ? 'active' : '' }}">
                <a href="{{ route('mahasiswa.manajemen_peminjaman') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-package">
                            <line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line>
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                        <span>Peminjaman Aset</span>
                    </div>
                </a>
            </li>

            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>Ruangan</span></div>
            </li>
            <li class="menu {{ Request::routeIs('pengajuan-peminjaman.mahasiswa') ? 'active' : '' }}">
                <a href="{{route(('pengajuan-peminjaman.mahasiswa'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span style="font-size: 13.5px">Pengajuan Peminjaman</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('daftar_peminjaman.mahasiswa') ? 'active' : '' }}">
                <a href="{{route('daftar_peminjaman.mahasiswa')}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        <span style="font-size: 13.5px">Daftar Peminjaman</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('ruangan.riwayat.mahasiswa') ? 'active' : '' }}">
                <a href="{{route('ruangan.riwayat.mahasiswa')}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <span style="font-size: 14px">Riwayat Peminjaman</span>
                    </div>
                </a>
            </li>

            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>Tugas Akhir</span></div>
            </li>
            <li class="menu {{ Request::routeIs('mahasiswa.index.tugas.akhir','mahasiswa.create.tugas.akhir','mahasiswa.edit.tugas.akhir') ? 'active' : '' }}">
                <a href="{{route(('mahasiswa.index.tugas.akhir'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <rect height="18" rx="2" ry="2" width="18" x="3" y="3" />
                            <line x1="12" x2="12" y1="8" y2="16" />
                            <line x1="8" x2="16" y1="12" y2="12" />
                        </svg>
                        <span>Judul Tugas Akhir</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('mahasiswa.index.sempro','mahasiswa.create.sempro') ? 'active' : '' }}">
                <a href="{{route(('mahasiswa.index.sempro'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Seminar Proposal</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('mahasiswa.index.semhas') ? 'active' : '' }}">
                <a href="{{route(('mahasiswa.index.semhas'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Seminar Hasil</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('mahasiswa.sidang.index','mahasiswa.sidang.create') ? 'active' : '' }}">
                <a href="{{route(('mahasiswa.sidang.index'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Sidang Akhir</span>
                    </div>
                </a>
            </li>
        </ul>

    </nav>

</div>