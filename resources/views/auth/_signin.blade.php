<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            @vite(['resources/scss/light/assets/authentication/auth-cover.scss'])
            @vite(['resources/scss/dark/assets/authentication/auth-cover.scss'])
            <!--  END CUSTOM STYLE FILE  -->
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

            <div class="auth-container d-flex">

                <div class="container mx-auto align-self-center">

                    <div class="row">

                        <div
                            class="col-6 d-lg-flex d-none h-100 my-auto top-0 start-0 text-center justify-content-center flex-column">
                            <div class="auth-cover-bg-image"></div>
                            <div class="auth-overlay"></div>

                            <div class="auth-cover">

                                <div class="position-relative">

                                    <img src="{{ Vite::asset('resources/images/auth-cover.svg') }}" alt="auth-img">

                                    <h2 class="mt-5 text-white font-weight-bolder px-2">SATU MIPA</h2>
                                    <p class="text-white px-2">Sistem Manajemen Terpadu MIPA</p>
                                </div>

                            </div>

                        </div>

                        <div
                            class="col-xxl-4 col-xl-5 col-lg-5 col-md-8 col-12 d-flex flex-column align-self-center ms-lg-auto me-lg-0 mx-auto">
                            <div class="card">
                                <div class="card-body">
                                    <x-auth-session-status class="mb-4" :status="session('status')" />

                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-12 mb-3">

                                                <h2>Login</h2>
                                                <p>Masukkan Email anda yang sudah terdaftar</p>

                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="email"
                                                        name="email">
                                                </div>
                                                <x-input-error :messages="$errors->get('email')" class="mt-2" />

                                            </div>
                                            <div class="col-12">
                                                <div class="mb-4">
                                                    <label class="form-label">Password</label>
                                                    <input type="password" class="form-control" id="password"
                                                        name="password">
                                                </div>
                                                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                                            </div>
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label for="remember_me" class="inline-flex items-center">
                                                        <input id="remember_me" type="checkbox"
                                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                                            name="remember">
                                                        <span class="ml-2 text-sm text-gray-600">Ingat Saya</span>
                                                    </label>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="mb-4">
                                                    <button class="btn btn-secondary w-100">Masuk</button>
                                                </div>
                                            </div>



                                            <div class="col-12">
                                                <div class="text-center">
                                                    <p class="mb-0">Belum punya akun ? <br><a
                                                            href="{{ route('auth.register_dosen') }}"
                                                            class="text-warning">Aktivasi Sebagai Dosen</a> | <a
                                                            href="{{ route('auth.register_mahasiswa') }}"
                                                            class="text-warning">Aktivasi Sebagai Mahasiswa</a></p>
                                                            {{-- aktifasi itu pke v bkn f --}}
                                                </div>
                                                <div class="col-12">
                                                    <div class="text-center">
                                                        <p class="mb-0"><a href="{{ route('auth.forgot-password') }}"
                                                                class="text-primary">Lupa Password ?</a></p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!--  BEGIN CUSTOM SCRIPTS FILE  -->
            <x-slot:footerFiles>
                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>
