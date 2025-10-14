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

                                    <div class="row">

                                        <form method="POST" action="{{ route('auth.register_mahasiswa') }}">

                                            @if (session()->has('message'))
                                                <div class="text-center" style="color:red">
                                                    {{ session()->get('message') }}
                                                </div>
                                            @endif
                                            @csrf
                                            <div class="col-md-12 mb-3">

                                                <h2>Mendaftar Sebagai Mahasiswa</h2>
                                                <p>Masukkan NIM, Password SIAKAD dan Email untuk Mendaftar</p>

                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">NIM</label>

                                                    <input id="nim_nip" type="text" name='nim_nip'
                                                        value="{{ old('nim_nip') }}" class="form-control" required />

                                                    <x-input-error :messages="$errors->get('nim_nip')" class="mt-2" />
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input id="email" type="email" name='email'
                                                        value="{{ old('email') }}" class="form-control" required />
                                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Password</label>
                                                    <input id="password" type="password" name='password'
                                                        value="{{ old('password') }}" class="form-control"
                                                        autocomplete="new-password" required />
                                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Ulangi Password Diatas</label>
                                                    <input id="password_confirmation" type="password"
                                                        name='password_confirmation'
                                                        value="{{ old('password_confirmation') }}" class="form-control"
                                                        required />
                                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-4">
                                                    <button type="submit"
                                                        class="btn btn-secondary w-100">Daftarkan</button>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="text-center">
                                                    <p class="mb-0">Sudah punya akun ? <a href="javascript:void(0);"
                                                            class="text-warning">Login</a></p>
                                                </div>
                                            </div>
                                    </div>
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
