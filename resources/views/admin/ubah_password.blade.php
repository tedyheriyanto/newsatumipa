<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Ubah Password
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <link type="text/css" rel="stylesheet" href="{{ asset('fontawesome-free-6.4.2-web/css/all.min.css') }}">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <link rel="stylesheet" href="{{asset('plugins/apex/apexcharts.css')}}">
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            @vite(['resources/scss/light/assets/components/list-group.scss'])
            @vite(['resources/scss/light/assets/widgets/modules-widgets.scss'])

            @vite(['resources/scss/dark/assets/components/list-group.scss'])
            @vite(['resources/scss/dark/assets/widgets/modules-widgets.scss'])

            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])

            @vite(['resources/scss/light/assets/components/modal.scss'])
            <link rel="stylesheet" href="build/assets/search.fa396602.css">
            @vite(['resources/scss/light/assets/components/modal.scss'])
            @vite(['resources/scss/light/assets/apps/contacts.scss'])

            @vite(['resources/scss/dark/assets/components/modal.scss'])
            @vite(['resources/scss/dark/assets/apps/contacts.scss'])
            @vite(['resources/rtl/scss/light/assets/elements/custom-pagination.scss', 'resources/rtl/scss/dark/assets/elements/custom-pagination.scss'])

            <!--  END CUSTOM STYLE FILE  -->
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

            <!-- BREADCRUMB -->
            <div class="page-meta">
                <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Pengguna</li>
                        <li class="breadcrumb-item active" aria-current="page">Ubah Password</li>
                    </ol>
                </nav>
            </div>
            <nav class="navbar bg-body-tertiary">
                <div class="container-fluid">
                    <h2>Ubah Password</h2>

                </div>
            </nav>

            <div class="col-xl-6 col-lg-5 col-md-8 col-sm-7 filtered-list-search layout-spacing align-self-center">
                <form class="form-inline my-2 my-lg-0" action="{{ url()->current() }}" method="GET">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="search" class="form-control product-search" id="input-search" placeholder="Nama atau NIM" name="keyword" value="{{ request()->input('keyword') }}">

                    </div>
                </form>
            </div>





            @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
            @endif @if (session('gagal'))
            <div class="alert alert-danger">
                {{ session('gagal') }}
            </div>
            @endif @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif @if($errors) @foreach ($errors->all() as $gagal)
            <div class="alert alert-danger">{{ $gagal }}</div>
            @endforeach @endif

            @role('administrator')
            <form class="form" action="{{route('admin.ubah.password',$user->id)}}" method="post">
                @endrole
                @role('superadministrator')
                <form class="form" action="{{route('postChangePassword',$user->id)}}" method="post">
                    @endrole
                    @csrf
                    <div class="mb-3">
                        <label for="new_password" placeholder="New Password" required class="form-label">Password Baru</label>
                        <input id="new_password" class="form-control" placeholder="New Password" type="password" name="new_password" placeholder="Masukkan Password Baru" required class="form-label">

                    </div>
                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Konfirmasi Password</label>

                        <input id="new_password_confirmation" class="form-control" type="password" name="new_password_confirmation" placeholder="Konfirmasi Password" required onkeyup="validate_password()">
                    </div>
                    <span id="wrong_pass_alert"></span>
                    </br>
                    </br>

                    <div class="buttons">
                        <button id="create" type="submit" class="btn btn-primary text-center">
                            Submit
                        </button>
                    </div>
                </form>


                <!--  BEGIN CUSTOM SCRIPTS FILE  -->
                <x-slot:footerFiles>

                    <script src="{{asset('plugins/apex/apexcharts.min.js')}}">
                    </script>
                    {{-- <script src="{{asset('plugins/apex/custom-apexcharts.js')}}"></script> --}}
                    @vite(['resources/assets/js/widgets/modules-widgets.js'])
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>

                    <script type="text/javascript">
                        function validate_password() {

                            var pass = document.getElementById('new_password').value;
                            var confirm_pass = document.getElementById('new_password_confirmation').value;
                            if (confirm_pass != pass) {
                                document.getElementById('wrong_pass_alert').style.color = 'red';
                                document.getElementById('wrong_pass_alert').innerHTML = 'Password baru dan konfirmasi berbeda';
                                document.getElementById('create').disabled = true;
                                document.getElementById('create').style.opacity = (0.4);
                            } else {
                                document.getElementById('wrong_pass_alert').style.color = 'green';
                                document.getElementById('wrong_pass_alert').innerHTML =
                                    'Password sama';
                                document.getElementById('create').disabled = false;
                                document.getElementById('create').style.opacity = (1);
                            }
                        }

                        $(function() {

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            /*------------------------------------------
                            --------------------------------------------
                            Click to Button
                            --------------------------------------------
                            --------------------------------------------*/
                            $('#createNewProduct').click(function() {
                                $('#saveBtn').val("create-product");
                                $('#product_id').val('');
                                $('#productForm').trigger("reset");
                                $('#modelHeading').html("Tambahkan Akun");
                                $('#ajaxModel').modal('show');
                            });

                            /*------------------------------------------
                            --------------------------------------------
                            Click to Edit Button
                            --------------------------------------------
                            --------------------------------------------*/

                            /*------------------------------------------
                            --------------------------------------------
                            Create Product Code
                            --------------------------------------------
                            --------------------------------------------*/
                            $('#saveBtn').click(function(e) {
                                e.preventDefault();
                                $(this).html('Sending..');

                                $.ajax({
                                    data: $('#productForm').serialize(),
                                    url: "{{ route('tambah.admin-user') }}",
                                    type: "POST",
                                    dataType: 'json',
                                    success: function(data) {

                                        $('#productForm').trigger("reset");
                                        $('#ajaxModel').modal('hide');
                                        table.draw();

                                    },
                                    error: function(data) {
                                        console.log('Error:', data);
                                        $('#saveBtn').html('Save Changes');

                                    }
                                });
                            });

                            /*------------------------------------------
                            --------------------------------------------
                            Delete Product Code
                            --------------------------------------------
                            --------------------------------------------*/

                        });

                        $('.show_confirm').click(function(event) {

                            var form = $(this).closest("form");

                            var name = $(this).data("name");

                            event.preventDefault();

                            swal({
                                title: `Apakah yakin untuk hapus data ini?`,
                                text: "Jika data sudah terhapus, tidak bisa dikembalikan.",
                                icon: "warning",
                                buttons: true,
                                dangerMode: true
                            }).then((willDelete) => {

                                if (willDelete) {

                                    form.submit();

                                }

                            });

                        });
                    </script>
                    </x-slot>
                    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>