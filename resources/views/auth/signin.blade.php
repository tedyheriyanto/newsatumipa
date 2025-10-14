<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}

        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <link type="text/css" rel="stylesheet" href="{{ asset('fontawesome-free-6.4.2-web/css/all.min.css') }}">
            <link rel="stylesheet" href="{{asset('plugins/apex/apexcharts.css')}}">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <!--  BEGIN CUSTOM STYLE FILE  -->
            @vite(['resources/scss/light/assets/authentication/auth-cover.scss'])
            @vite(['resources/scss/dark/assets/authentication/auth-cover.scss'])
            <!--  END CUSTOM STYLE FILE  -->
            <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" />
            <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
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
            <div style="background-image:url('Icons/BG.png');  
            background-position: center;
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
                                        <form method="POST" action="javascript:void(0)" id="form-login">
                                            @csrf
                                            <div class="row m-lg-4">
                                                <h2 class="fw-bolder text-center" style="color: rgb(0, 80, 155)">Login
                                                </h2>
                                                <p style="background-color: khaki; border-radius: 0.5em;">
                                                    Anda dapat login dengan menggunakan akun SIAKAD Untan atau Email yang didaftarkan oleh Jurusan
                                                </p>
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">NIM/NIP (SIAKAD) atau Email(Operator)</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-transparent" id="basic-addon1">
                                                                <i class="fa fa-envelope"></i>

                                                            </span>
                                                            <input type="loginname" id="loginname" name="loginname" class="form-control dark:border-transparent bg-white" placeholder="123456" aria-label="Email" aria-describedby="basic-addon1" required>
                                                        </div>
                                                    </div>
                                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                                    <x-input-error :messages="$errors->get('nim_nip')" class="mt-2" />
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-4">
                                                        <label class="form-label">Password (SIAKAD)</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-transparent" id="basic-addon1">
                                                                <i class="fa fa-lock"></i>
                                                            </span>
                                                            <input type="password" id="password" name="password" class="form-control bg-white" placeholder="Masukkan Password" aria-label="Password" aria-describedby="basic-addon1" required>
                                                        </div>
                                                    </div>
                                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />

                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label for="remember_me" class="d-flex gap-2 items-center">
                                                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                                            <span class="ml-2 text-sm text-gray-600">Ingatkan
                                                                saya</span>
                                                        </label>

                                                    </div>
                                                </div>


                                                <div class="d-flex justify-content-center">
                                                    <a id="login" href="javascript:void(0)" onclick="login()" class="button py-2 text-center rounded mb-4" style="width: 100%">Masuk</a>
                                                </div>
                                                <div class="col-12">

                                                    <div class="col-12">
                                                        <div class="text-center">
                                                            <p class="mb-0"><a href="{{ route('password.request') }}" class="text-primary">Lupa Password ?</a></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                            <div class="modal fade" id="staticBackdrop2" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                {{csrf_field()}}
                                <div class="modal-dialog">
                                    <div class="modal-content bg-white">
                                        <div class="modal-header">
                                            <p id="modelHeading" class="modal-title">Anda baru pertama kali login. Silahkan masukkan email anda!</p>

                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" id="staticBackdrop" action="javascript:void(0)" name="staticBackdrop" class="form-horizontal">
                                                <div class="form-group">
                                                    <label for="recipient-name" class="col-form-label">Email</label>
                                                    <input class="form-control" id="email" name="email" required>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" id="login2" href="javascript:void(0)" class="btn btn-primary" id="saveBtn" onclick="tambah()" value="create">Tambahkan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>



                            <div class="col-lg-6 d-none d-lg-block">
                                <div class="position-absolute">
                                    <p class="fw-bold" style="font-size: 10em; margin-top: -100px; color: rgba(0, 0, 0, 0.158)">SATU
                                    </p>
                                </div>
                                <div class="position-absolute">
                                    <img src="{{ asset('Icons/chart.png') }}" alt="" style="margin-top: 330px; margin-left: 500px">
                                </div>
                                <div class="position-absolute">
                                    <img src="{{ asset('Icons/quite.png') }}" alt="" style="margin-top: 130px;">
                                </div>
                                <div class="position-absolute">
                                    <img src="{{ asset('Icons/heart.png') }}" alt="" style="margin-top: 10px; margin-left: 500px">
                                </div>
                                <div class="position-absolute">
                                    <p class="fw-bold" style="font-size: 10em; margin-top: 400px; margin-left: 400px; color: rgba(0, 0, 0, 0.158)">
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
                <script src="{{asset('plugins/apex/apexcharts.min.js')}}"></script>
                <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
                <script type="text/javascript">
                    function login() {
                        loginnameval = $('#loginname').val();
                        var email = $('#loginname').val();
                        document.getElementById('login').innerHTML = 'Tunggu ...';

                        $.ajax({
                            url: 'login',
                            method: 'post',
                            data: $('#form-login').serialize(),
                            success: function(res) {
                                window.location = '/dashboard'
                                document.getElementById('login').innerHTML = 'Tunggu ...'
                            },
                            error: function(err) {
                                function IsEmail(email) {
                                    var regex =
                                        /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                                    if (!regex.test(loginnameval)) {
                                        return false;
                                    } else {
                                        return true;
                                    }
                                }

                                if ($.isNumeric(loginnameval)) {
                                    $.ajax({
                                        url: '{{ route("validasi-dosen") }}',
                                        method: 'post',
                                        data: $('#form-login').serialize(),
                                        success: function() {
                                            $('#staticBackdrop2').modal({
                                                show: true,
                                                backdrop: "static",
                                                keyboard: false,
                                            });
                                            $('#staticBackdrop').modal('show')
                                        },
                                        error: function(res) {
                                            swal({
                                                title: "Data tidak valid",
                                                text: "Masukkan data dengan benar!",
                                                icon: "warning",
                                                buttons: false,
                                            });
                                            document.getElementById('login').innerHTML = 'Masuk'

                                        }
                                    })
                                } else if (IsEmail(email) == true) {
                                    swal({
                                        title: "Gagal Login",
                                        text: "Periksa kembali email dan password atau Hubungi admin jurusan (untuk dosen dan mahasiswa) dan admin fakultas untuk tenaga kependidikan",
                                        icon: "error",
                                        buttons: false,
                                    });

                                } else if (typeof loginnameval === 'string') {
                                    $.ajax({
                                        url: '{{ route("auth.register_mahasiswa.store") }}',
                                        method: 'post',
                                        data: $('#form-login').serialize(),
                                        success: function() {
                                            $('#staticBackdrop2').modal({
                                                show: true,
                                                backdrop: "static",
                                                keyboard: false,
                                            });
                                            $('#staticBackdrop').modal('show')
                                        },
                                        error: function(res) {
                                            swal({
                                                title: "Data tidak valid",
                                                text: "Masukkan data dengan benar!",
                                                icon: "warning",
                                                buttons: false,
                                            });
                                            document.getElementById('login').innerHTML = 'Masuk'

                                        }
                                    })
                                }





                            }
                        })
                    }

                    function tambah() {
                        var formData = {
                            loginname: $("#loginname").val(),
                            email: $("#email").val(),
                            password: $("#password").val(),
                        };

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        function IsEmail(email) {
                            var regex =
                                /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                            if (!regex.test($("#email").val())) {
                                return false;
                            } else {
                                return true;
                            }
                        }

                        if ($.isNumeric(loginnameval)) {
                            $.ajax({
                                url: '{{ route("dosen") }}',
                                method: 'post',
                                data: formData,
                                success: function(res) {
                                    window.location = '/dashboard'
                                    document.getElementById('login2').innerHTML = 'Tunggu ...'
                                },
                                error: function(res) {
                                    if (IsEmail(email) == false) {
                                        return swal({
                                            title: "Format email tidak sesuai",
                                            text: "Masukkan format email yang tepat!",
                                            icon: "warning",
                                            buttons: false,
                                        });;
                                    } else {
                                        return swal({
                                            title: "Email telah digunakan",
                                            text: "Masukkan email lainnya!",
                                            icon: "warning",
                                            buttons: false,
                                        });;
                                    }
                                }
                            })
                        } else {
                            $.ajax({
                                url: '{{ route("berhasil") }}',
                                method: 'post',
                                data: formData,
                                success: function(res) {
                                    window.location = '/dashboard'
                                    document.getElementById('login2').innerHTML = 'Tunggu ...'
                                },
                                error: function(res) {
                                    if (IsEmail(email) == false) {
                                        return swal({
                                            title: "Format email tidak sesuai",
                                            text: "Masukkan format email yang tepat!",
                                            icon: "warning",
                                            buttons: false,
                                        });;
                                    } else {
                                        return swal({
                                            title: "Email telah digunakan",
                                            text: "Masukkan email lainnya!",
                                            icon: "warning",
                                            buttons: false,
                                        });;
                                    }
                                }
                            })
                        }

                    }
                </script>
                </x-slot>
                <!-- END CUSTOM SCRIPTS FILE -->
</x-base-layout>