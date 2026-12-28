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
                    <a href="{{route('dashboard')}}">
                        <img src="{{Vite::asset('resources/images/logo.svg')}}" class="navbar-logo logo-dark" alt="logo">
                        <img src="{{Vite::asset('resources/images/logo2.svg')}}" class="navbar-logo logo-light" alt="logo">
                    </a>
                </div>
                <div class="nav-item theme-text">
                    <a href="{{route('dashboard')}}" class="nav-link"> SATUMIPA </a>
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
                <a href="{{route('dashboard')}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Dashboard:Adm</span>
                    </div>
                </a>
            </li>

            <li class="menu {{ Request::routeIs('admin.pengumuman') ? 'active' : '' }}">
                <a href="{{route(('admin.pengumuman'))}}" aria-expanded="false" class="dropdown-toggle">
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
                <div class="heading">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>Ruangan</span>
                </div>
            </li>
            <li class="menu {{ Request::routeIs('admin.jadwal') ? 'active' : '' }}">
                <a href="{{route(('admin.jadwal'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <!-- https://feathericons.dev/?search=check-square&iconset=feather -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Jadwal</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('admin.membuat-jadwal') ? 'active' : '' }}">
                <a href="{{route(('admin.membuat-jadwal'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        <span>Kelola Jadwal</span>
                    </div>
                </a>
            </li>

            <!-- Tugas Akhir -->
            <li class="menu menu-heading">
                <div class="heading">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>Tugas Akhir</span>
                </div>
            </li>
            <li class="menu {{ Request::routeIs('admin.index.judul','admin.riwayat.pendaftaran')  ? 'active' : '' }}">
                <a data-target="#submenu0" data-toggle="collapse" aria-expanded=" false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                        <span>Pendaftaran Judul</span>
                    </div>
                </a>
                <ul class="collapse nav flex-column ms-1" id="submenu0" data-bs-parent="#menu">
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.pendaftaran-TA') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.judul'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="-0.5 -0.5 14 14">
                                    <g id="add-bell-notification--notification-alarm-alert-bell-add">
                                        <path id="Vector" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M4.642857142857143 12.535714285714286h1.8571428571428572" stroke-width="1"></path>
                                        <path id="Vector_2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M4.726428571428571 1.950092857142857c-0.8169664285714285 0.19085857142857143 -1.545254285714286 0.6526928571428572 -2.0662664285714287 1.31027C2.139159285714286 3.917949285714286 1.8561214285714285 4.732547857142857 1.8571428571428572 5.571521428571429v3.25c0 0.36940428571428574 -0.1467514285714286 0.7237285714285714 -0.40795857142857145 0.9849357142857142S0.8336946428571429 10.214378571428572 0.4642857142857143 10.214378571428572h10.214285714285715c-0.36938571428571426 0 -0.7237285714285714 -0.1467142857142857 -0.9849357142857142 -0.4079214285714286S9.285714285714286 9.190925714285713 9.285714285714286 8.821521428571428v-0.4642857142857143" stroke-width="1"></path>
                                        <path id="Vector_3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M9.75 0.4642857142857143v5.571428571428571" stroke-width="1"></path>
                                        <path id="Vector_4" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M6.964285714285714 3.25h5.571428571428571" stroke-width="1"></path>
                                    </g>
                                </svg>
                                <span style="font-size: 13px;">Data Pendaftaran</span>

                            </div>
                        </a>
                    </li>
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.penerimaan.judul') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.penerimaan.judul'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Riwayat Pendaftaran</span>

                            </div>
                        </a>
                    </li>
                </ul>

            </li>
            <li class="menu {{ Request::routeIs('admin.index.sempro','admin.show.sempro','admin.index.penerimaan.sempro','admin.show.penerimaan.sempro') ? 'active' : '' }}">
                <a data-target="#submenu1" data-toggle="collapse" aria-expanded=" false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                        <span>Seminar Proposal</span>
                    </div>
                </a>
                <ul class="collapse nav flex-column ms-1" id="submenu1" data-bs-parent="#menu">
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.sempro','admin.show.sempro') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.sempro'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Data Pendaftaran</span>

                            </div>
                        </a>
                    </li>
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.penerimaan.sempro') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.penerimaan.sempro'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Data Penerimaan</span>
                            </div>
                        </a>
                    </li>

                </ul>
            </li>

            <li class="menu {{ Request::routeIs('admin.index.semhas','admin.index.penerimaan.semhas') ? 'active' : '' }}">
                <a data-target="#submenu2" data-toggle="collapse" aria-expanded=" false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                        <span>Seminar Hasil</span>
                    </div>
                </a>
                <ul class="collapse nav flex-column ms-1" id="submenu2" data-bs-parent="#menu">
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.semhas') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.semhas'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Data Pendaftaran</span>

                            </div>
                        </a>
                    </li>
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.penerimaan.semhas') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.penerimaan.semhas'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Data Penerimaan</span>
                            </div>
                        </a>
                    </li>

                </ul>
            </li>

            <li class="menu {{ Request::routeIs('admin.index.sidang','admin.index.penerimaan.sidang') ? 'active' : '' }}">
                <a data-target="#submenu3" data-toggle="collapse" aria-expanded=" false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                        <span>Sidang Akhir</span>
                    </div>
                </a>
                <ul class="collapse nav flex-column ms-1" id="submenu3" data-bs-parent="#menu">
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.sidang') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.sidang'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Data Pendaftaran</span>

                            </div>
                        </a>
                    </li>
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.penerimaan.sidang') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.penerimaan.sidang'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Data Penerimaan</span>
                            </div>
                        </a>
                    </li>

                </ul>
            </li>


            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>Data</span></div>
            </li>
            <li class="menu {{ Request::routeIs('admin.index.parameter.sempro','admin.create.parameter.sempro','admin.edit.parameter.sempro') ? 'active' : '' }}">
                <a data-target="#parameter" data-toggle="collapse" aria-expanded=" false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                        <span>Parameter Penilaian</span>
                    </div>
                </a>
                <ul class="collapse nav flex-column ms-1" id="parameter" data-bs-parent="#menu">
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.parameter.sempro','admin.create.parameter.sempro','admin.edit.parameter.sempro') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.parameter.sempro'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Seminar Proposal</span>

                            </div>
                        </a>
                    </li>
                    <li style="padding-left: 15px" class=" menu {{ Request::routeIs('admin.index.parameter.semhas','admin.create.parameter.semhas','admin.edit.parameter.semhas') ? 'active'  : '' }}">
                        <a href="{{route(('admin.index.parameter.semhas'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Seminar Hasil</span>
                            </div>
                        </a>
                    </li>
                    <li style="padding-left: 15px;" class=" menu {{ Request::routeIs('admin.index.parameter.sidang','admin.create.parameter.sidang','admin.edit.parameter.sidang') ? 'active' : '' }}">
                        <a href="{{route(('admin.index.parameter.sidang'))}}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 13px;">Sidang Akhir</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu {{ Request::routeIs('admin.datapengguna') ? 'active' : '' }}">
                <a href="" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <span>User</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('minat.*') ? 'active' : '' }}">
                <a href="{{route(('minat.index'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <circle cx="12" cy="12" r="6" />
                            <circle cx="12" cy="12" r="2" />
                        </svg>
                        <span>Minat</span>
                    </div>
                </a>
            </li>

    </nav>

</div>