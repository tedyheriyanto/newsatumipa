<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}

        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            @vite(['resources/scss/light/assets/authentication/auth-boxed.scss'])
            @vite(['resources/scss/dark/assets/authentication/auth-boxed.scss'])
            <!--  END CUSTOM STYLE FILE  -->
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

            <div class="auth-container d-flex">

                <div class="container mx-auto align-self-center">
                    <div class="row">

                        <div
                            class="col-xxl-4 col-xl-5 col-lg-5 col-md-8 col-12 d-flex flex-column align-self-center mx-auto">

                            <div class="card mt-3 mb-3">
                                <div class="card-body">

                                    <form id="form-regis" method="POST"action="javascript:void(0)" class="row">
                                        <div class="col-md-12 mb-3">

                                            <h2>Sign Up</h2>
                                            <p style="color:rgba(143, 96, 8, 0.842) ">*Masukkan NIM dan Password sesuai
                                                akun siakad anda</p>
                                            <p style="color:rgb(196, 1, 1) " id="siakad-error"> </p>
                                            <h6 class="flex justify-center text-center text-success fw-bold"
                                                id="account-exist">
                                            </h6>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">NIM</label>
                                                <input type="text" name="nim" id="nim"
                                                    class="form-control add-billing-address-input">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input name="email" id="email" type="email"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <input onchange="onChangeClean()" name="password" id="password"
                                                    type="password" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Konfirmasi Password</label>
                                                <input onchange="onChangeClean()" name="password_confirmation"
                                                    id="password_confirmation" type="password" class="form-control">
                                                <p style="color:rgb(196, 1, 1) " id="pass-error"> </p>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <div class="form-check form-check-primary form-check-inline">
                                                    <input class="form-check-input me-3" type="checkbox"
                                                        id="form-check-default">
                                                    <label class="form-check-label" for="form-check-default">
                                                        I agree the <a href="javascript:void(0);"
                                                            class="text-primary">Terms and Conditions</a>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="mb-4">
                                                <button type="submit" onclick="register()"
                                                    class="btn btn-secondary w-100">SIGN
                                                    UP</button>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-4">
                                            <div class="">
                                                <div class="seperator">
                                                    <hr>
                                                    <div class="seperator-text"> <span>Or continue with</span></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-4 col-12">
                                            <div class="mb-4">
                                                <button class="btn  btn-social-login w-100 ">
                                                    <img src="{{ Vite::asset('resources/images/google-gmail.svg') }}"
                                                        alt="" class="img-fluid">
                                                    <span class="btn-text-inner">Google</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col-sm-4 col-12">
                                            <div class="mb-4">
                                                <button class="btn  btn-social-login w-100">
                                                    <img src="{{ Vite::asset('resources/images/github-icon.svg') }}"
                                                        alt="" class="img-fluid">
                                                    <span class="btn-text-inner">Github</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col-sm-4 col-12">
                                            <div class="mb-4">
                                                <button class="btn  btn-social-login w-100">
                                                    <img src="{{ Vite::asset('resources/images/twitter.svg') }}"
                                                        alt="" class="img-fluid">
                                                    <span class="btn-text-inner">Twitter</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="text-center">
                                                <p class="mb-0">Already have an account ? <a
                                                        href="javascript:void(0);" class="text-warning">Sign in</a></p>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script>
    function onChangeClean() {
        document.getElementById('pass-error').innerHTML = ''
        document.getElementById('siakad-error').innerHTML = ''
    }

    function register() {
        const x = document.getElementById("password").value;
        const y = document.getElementById("password_confirmation").value;
        if (x !== y) return document.getElementById('pass-error').innerHTML = 'Password tidak cocok!';
        const url_req = "https://presensi.untan.ac.id/api/v2/mahasiswa/login-mahasiswa";
        $.ajax({
            url: url_req,
            type: "POST",
            data: $('#form-regis').serialize(),
            success: function(res) {
                const url = "{{ route('register') }}";

                $.ajax({
                    type: "POST",
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr(
                            'content'))
                    },
                    url: url,
                    data: {
                        name: res.USER.nama,
                        nim_nip: $("#nim").val(),
                        email: $("#email").val(),
                        password: $("#password").val(),
                        password_confirmation: $("#password_confirmation").val(),
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        window.location.href = "/login"
                    },
                    statusCode: {
                        422: function() {
                            document.getElementById('account-exist').innerHTML =
                                'Akun sudah terdaftar'
                        }
                    }
                })
            },
            error: function(res) {
                if (res.status === 401) return document.getElementById('siakad-error').innerHTML =
                    '*NIM / Password siakad salah!';
            }
        })
    }
</script>
