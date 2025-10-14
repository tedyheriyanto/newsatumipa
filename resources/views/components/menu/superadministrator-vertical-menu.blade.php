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
                        <span>Dashboard:SuperA</span>
                    </div>
                </a>
            </li>

            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>User</span></div>
            </li>
            <li class="menu {{ Request::routeIs('data_pengguna.view') ? 'active' : '' }}">
                <a href="{{route(('data_pengguna.view'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Data Pengguna</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('superadmin.data.dosen.index') ? 'active' : '' }}">
                <a href="{{route(('superadmin.data.dosen.index'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Data Dosen</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('data_pengguna.ngatur') ? 'active' : '' }}">
                <a href="{{url('/ngatur')}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Manajemen Role</span>
                    </div>
                </a>
            </li>


            <li class="menu menu-heading">
                <div class="heading">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke- width="2" stroke- linecap="round" stroke- linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>Master</span>
                </div>
            </li>

            <li class="menu {{ Request::routeIs('jurusan.*') ? 'active' : '' }}">
                <a href="{{route(('jurusan.index'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <span>
                            <i data-feather="database"></i>
                            Jurusan
                        </span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('prodi.*') ? 'active' : '' }}">
                <a href="{{route(('prodi.index'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <span>
                            <i data-feather="database"></i>
                            Program Studi
                        </span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('ruangan.*') ? 'active' : '' }}">
                <a href="{{route(('ruangan.index.admin'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <span>
                            <i data-feather="database"></i>
                            Ruangan
                        </span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('laboratorium.*') ? 'active' : '' }}">
                <a href="{{route(('laboratorium.index'))}}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <span>
                            <i data-feather="database"></i>
                            Laboratorium
                        </span>
                    </div>
                </a>
            </li>




    </nav>

</div>