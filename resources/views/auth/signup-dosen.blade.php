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
            <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" />
            <style>
                .button {
                    background-color: rgb(0, 80, 155);
                    color: #fff
                }

                .button:hover {
                    background-color: rgb(0, 0, 0);
                    color: rgb(211, 212, 211);
                    transition: 0.3s;
                    margin: 0 10px 0 10px
                }
            </style>

            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->
            {{-- style="background-image: url({{ asset('Icons/BG.png') }});object-fit: cover;" --}}
            <div style="background-image: url({{ asset('Icons/BG.png') }});  background-position: center;
            height: 100%;
              background-repeat: no-repeat;
              background-size: cover; ">
              <div class="d-flex justify-content-start align-items-center gap-2 p-4">
                  <img src="{{ asset('Icons/logo.png') }}" alt="">
                  <p class="h1 mb-0 text-black fw-bolder">SATU<span class="text-info">MIPA</span> </p>
              </div>
              <div class="auth-container d-flex">
                <div class="container mx-auto align-self-center">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card bg-white">
                                <div class="card-body">
                                    <x-auth-session-status class="mb-4" :status="session('status')" />
                                    <form method="POST" action="{{route('auth.register_dosen.store')}}" id="form-register">
                                        @csrf
                                        <div class="row m-lg-4">
                                            <h2 class="fw-bolder text-center" style="color: rgb(0, 80, 155)">Register
                                            </h2>
                                            <p class="text-center text-gray">Masukkan NIP/NIDK, Password SIAKAD dan
                                                Email untuk Mendaftar</p>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">NIP/NIDK</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-transparent" id="basic-addon1">
                                                            <i class="fa fa-envelope"></i>
                                                        </span>
                                                        <input type="nim_nip" id="nim_nip" name="nim_nip"
                                                            class="form-control dark:border-transparent bg-white"
                                                            placeholder="Masukkan NIP/NIDK" aria-label="nim_nip"
                                                            aria-describedby="basic-addon1">
                                                    </div>
                                                </div>
                                                <x-input-error :messages="$errors->get('nim_nip')" class="mt-2" />
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-transparent" id="basic-addon1">
                                                            <i class="fa fa-envelope"></i>
                                                        </span>
                                                        <input type="email" id="email" name="email"
                                                            class="form-control dark:border-transparent bg-white"
                                                            placeholder="example@gmail.com" aria-label="Email"
                                                            aria-describedby="basic-addon1">
                                                    </div>
                                                </div>
                                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-4">
                                                    <label class="form-label">Password</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-transparent" id="basic-addon1">
                                                            <i class="fa fa-lock"></i>
                                                        </span>
                                                        <input type="password" id="password" name="password"
                                                            class="form-control bg-white"
                                                            placeholder="Masukkan Password" aria-label="Password"
                                                            aria-describedby="basic-addon1">
                                                    </div>
                                                </div>
                                                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                                            </div>
                                            <div class="col-12">
                                                <div class="mb-4">
                                                    <label class="form-label">Konfirmasi Password</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-transparent" id="basic-addon1">
                                                            <i class="fa fa-lock"></i>
                                                        </span>
                                                        <input type="password" id="password_confirmation"
                                                            name="password_confirmation" class="form-control bg-white"
                                                            placeholder="Konfirmasi Password"
                                                            aria-label="Konfirmasi Password"
                                                            aria-describedby="basic-addon1">
                                                    </div>
                                                </div>
                                                <x-input-error :messages="$errors->get('password_confirmation')"
                                                    class="mt-2" />

                                            </div>
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label for="remember_me" class="d-flex gap-2 items-center">
                                                        <input id="remember_me" type="checkbox"
                                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                                            name="remember">
                                                        <span class="ml-2 text-sm text-gray-600">Ingatkan
                                                            saya</span>
                                                    </label>

                                                </div>
                                            </div>


                                            <div class="d-flex justify-content-center">
                                                <button id="register" type="submit"
                                                    class="button py-2 text-center rounded mb-4"
                                                    style="width: 100%">Mendaftar</button>

                                            </div>

                                            <div class="col-12">
                                                <div class="text-center">
                                                    <p class="mb-0">Sudah punya akun ? <a href="/login"
                                                            class="text-warning">Login</a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="position-absolute">
                                <p class="fw-bold"
                                    style="font-size: 10em; margin-top: -100px; color: rgba(0, 0, 0, 0.158)">SATU</p>
                            </div>
                            <div class="position-absolute">
                                <img src="{{ asset('Icons/chart.png') }}" alt=""
                                    style="margin-top: 330px; margin-left: 500px">
                            </div>
                            <div class="position-absolute">
                                <img src="{{ asset('Icons/quite.png') }}" alt="" style="margin-top: 130px;">
                            </div>
                            <div class="position-absolute">
                                <img src="{{ asset('Icons/heart.png') }}" alt=""
                                    style="margin-top: 10px; margin-left: 500px">
                            </div>
                            <div class="position-absolute">
                                <p class="fw-bold"
                                    style="font-size: 10em; margin-top: 400px; margin-left: 400px; color: rgba(0, 0, 0, 0.158)">
                                    MIPA</p>
                            </div>
                            <img src="{{ asset('Icons/woman.png') }}" alt="">
                        </div>

                        {{-- endrow --}}
                    </div>
                </div>

            </div>

            </div>

            <!--  BEGIN CUSTOM SCRIPTS FILE  -->
            <x-slot:footerFiles>
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
                <script>
                    function register(){
                        document.getElementById('register').innerHTML = 'Loading...'
                        $.ajax({
                            url: '{{ route('auth.register_dosen.store') }}',
                            method: 'post',
                            data: $('#form-register').serialize(),
                            success: function(res) {
                                window.location = '/dashboard'
                                setTimeout(() => {
                                    document.getElementById('register').innerHTML = 'Mendaftar'
                                }, 1000)

                            }, error: function(res) {
                                console.log(res);
                                swal({
                                    title: `Data tidak valid`,
                                    text: "Masukkan data dengan benar!",
                                    icon: "warning",
                                    buttons: false,
                                });
                                setTimeout(() => {
                                    document.getElementById('register').innerHTML = 'Mendaftar'
                                }, 1000)
                            }
                        })
                    }
                </script>
                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>
