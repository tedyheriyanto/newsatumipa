<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])
            <link rel="stylesheet" href="{{ asset('plugins/table/datatable/datatables.css') }}">
            @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
            @vite(['resources/scss/light/assets/apps/invoice-list.scss'])
            <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" />
            @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
            @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
            <!--  END CUSTOM STYLE FILE  -->
            {{-- modal --}}
            @vite(['resources/scss/light/assets/components/carousel.scss'])
            @vite(['resources/scss/light/assets/components/modal.scss'])
            @vite(['resources/scss/light/assets/components/tabs.scss'])
            @vite(['resources/scss/dark/assets/components/carousel.scss'])
            @vite(['resources/scss/dark/assets/components/modal.scss'])
            @vite(['resources/scss/dark/assets/components/tabs.scss'])
            <link rel="stylesheet" href="{{ asset('plugins/animate/animate.css') }}">
            <link rel="stylesheet" href="{{ asset('plugins/filepond/filepond.min.css') }}">
            <link rel="stylesheet" href="{{ asset('plugins/filepond/FilePondPluginImagePreview.min.css') }}">
            @vite(['resources/scss/light/plugins/filepond/custom-filepond.scss'])
            @vite(['resources/scss/dark/plugins/filepond/custom-filepond.scss'])
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            {{-- Style input number / jumlah cart yg dipinjam --}}
            <style>
                input[type="number"] {
                    -webkit-appearance: textfield;
                    -moz-appearance: textfield;
                    appearance: textfield;
                }

                input[type=number]::-webkit-inner-spin-button,
                input[type=number]::-webkit-outer-spin-button {
                    -webkit-appearance: none;
                }

                .number-input {
                    border: 2px solid #ddd;
                    display: inline-flex;
                }

                .number-input,
                .number-input * {
                    box-sizing: border-box;
                }

                .number-input button {
                    outline: none;
                    -webkit-appearance: none;
                    background-color: transparent;
                    border: none;
                    align-items: center;
                    justify-content: center;
                    width: 3em;
                    height: 3em;
                    cursor: pointer;
                    margin: 0;
                    position: relative;
                    background: rgba(17, 153, 206, 0.5)
                }

                .number-input button:after {
                    display: inline-block;
                    position: absolute;
                    font-family: "Font Awesome 5 Free";
                    font-weight: 900;
                    content: '\f077';
                    transform: translate(-50%, -50%) rotate(180deg);
                }

                .number-input button.plus:after {
                    transform: translate(-50%, -50%) rotate(0deg);
                }
            </style>
            {{-- End style input number / jumlah cart yg dipinjam --}}
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->
            <x-slot:scrollspyConfig>
                data-bs-spy="scroll" data-bs-target="#navSection" data-bs-offset="100"
                </x-slot>
                <div class="row" id="cancel-row">
                    <div class="d-flex justify-content-between">
                        <div class="mt-4">

                            <p class="fw-bolder h4 ql-size-small text-black">Keranjang Pinjaman Aset</p>
                            <p class="small text-warning">*Pastikan jumlah aset yg ingin anda pinjam tersedia.</p>
                        </div>
                        <div class="mt-4">
                            <a class="px-4 py-2 bg-info text-white" href="javascript:void(0)" data-bs-toggle="modal"
                                data-bs-target="#detail_cetak">
                                <i class="fa fa-print"></i>

                                <span class="d-lg-inline d-none">Cetak Bukti Peminjaman</span>
                            </a>
                        </div>
                    </div>
                    @if (Session::has('status'))
                    <div class="mt-4">
                        <p class="alert alert-info">{{ Session::get('status') }}</p>
                    </div>
                    @endif
                    @if (Session::has('status-err'))
                    <div class="mt-4">
                        <p class="alert alert-danger">{{ Session::get('status-err') }}</p>
                    </div>
                    @endif

                    @foreach ($_get_lab_temp as $_lab)
                    <div class="col-xl-12 col-lg-12 col-sm-12 mt-2">
                        <p class="fw-bold fs-5" style="color: rgb(0, 80, 155)">{{ $_lab->nama_lab }}</p>
                        <?php $i = 0; ?>
                        @foreach ($_detail_cart as $_cart)
                        @if ($_cart->aset->laboratorium_id === $_lab->id)
                        <?php $i += 1; ?>
                        @include('mahasiswa.modal.detail_keranjang')
                        <div class="card mt-2">
                            <div class="card-body row">
                                <div class="d-flex gap-2 col-6 col-lg-4 align-items-center">
                                    <img alt="avatar" class="avatar img-thumbnail rounded-circle" width="50"
                                        src="{{ asset('uploads/Assets/' . $_cart->aset->foto) }}">
                                    <div>
                                        <h6 class="fw-bold text-nowrap">
                                            {{ $_cart->aset->nama_aset }}
                                        </h6>
                                        <div class="d-flex align-items-center justify-content-start gap-1 text-gray">
                                            <i class="fa fa-warehouse"></i>
                                            <p class="align-self-center mb-0 user-name">
                                                {{ $_lab->nama_lab }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-lg-4 align-items-lg-center gap-2 d-none d-lg-flex ">
                                    <form id="form-jumlah{{ $_cart->id }}" action="javascript:void(0)" method="POST"
                                        class="number-input form-group ml-3 border-0 float-right">
                                        @csrf
                                        <button
                                            onclick="this.parentNode.querySelector('input[type=number]').stepDown(), cartUpdate({{ $_cart->id }})"
                                            class="minus text-white px-3"
                                            style="height: 30px ; width: 20px; border-top-left-radius: 50px; border-bottom-left-radius: 50px"></button>

                                        <input id="jumlah{{ $_cart->id }}" class="text-center border border-info"

                                            min="1" max="{{ $_cart->aset->jumlah_aset }}"  name="jumlah"
                                            value="{{ $_cart->jumlah }}" type="number"
                                            style="width: 60px; height: 30px; background-color: rgba(234,241,255,.74);"
                                            readonly>


                                        <button
                                            onclick="this.parentNode.querySelector('input[type=number]').stepUp(), cartUpdate({{ $_cart->id }})"
                                            class="plus text-white px-3"
                                            style="height: 30px ; width: 20px; border-top-right-radius: 50px; border-bottom-right-radius: 50px"></button>
                                    </form>
                                    <div>
                                        <div class="d-flex align-items-center text-info justify-content-start gap-1 ">
                                            <i class="fa fa-circle"></i>
                                            <p class="align-self-center mb-0 user-name ">Jumlah aset yg tersedia : <span
                                                    id="jumlah_aset{{ $_cart->id }}">{{
                                                    $_cart->aset->jumlah_aset }}</span></p>
                                        </div>

                                        <p class="small text-danger" id="noted{{ $_cart->id }}">
                                            @if ($_cart->jumlah > $_cart->aset->jumlah_aset)
                                            *Jumlah aset tidak tersedia dipinjam.
                                            @endif
                                        </p>

                                    </div>
                                </div>
                                <div class="d-flex gap-2 col-lg-4 align-items-center justify-content-end">
                                    <a href="javascript:void(0)" class="badge badge-light-warning px-4 py-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detail_keranjang{{ $_cart->id }}">Detail</a>
                                    <form id="delete-keranjang{{ $_cart->id }}" action="javascript:void(0)"
                                        method="post">
                                        @csrf
                                        <button type="submit" class="badge badge-light-danger px-4 py-2"
                                            onclick="batalkan({{ $_cart->id }})">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @endforeach
                    {{-- javascript:void(0) --}}
                </div>


                @if (!$_get_lab_temp)
                <div class="alert alert-arrow-right alert-icon-right alert-light-success alert-dismissible fade show mb-4"
                    role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-alert-circle">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12" y2="16"></line>
                    </svg>


                    <strong>Hai </strong>{{ auth()->user()->name }}, anda belum memasukkan sesuatu ke keranjang.
                </div>
                @else
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf
                    <div class="fa-pull-right text-white shadow-none">
                        <button type="submit" class="bg-success rounded btn btn-lg text-white">Pinjam
                            Sekarang</button>
                    </div>
                </form>
                @endif



                <!--  BEGIN CUSTOM SCRIPTS FILE  -->
                <x-slot:footerFiles>
                    <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
                    @vite(['resources/assets/js/custom.js'])
                    @vite(['resources/assets/js/widgets/modules-widgets.js'])
                    </x-slot>
                    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
<script>
    function cartUpdate(id) {
        const url = "keranjang/update/" + id;
        const formJumlah = $("#form-jumlah" + id).serialize();
        $.ajax({
            url: url,
            method: 'post',
            data: formJumlah,
        });
        const jumlah_aset = document.getElementById('jumlah_aset'+id).textContent
        const jumlah      = $('#jumlah'+id).val()

        if (jumlah > jumlah_aset){
            document.getElementById('noted'+id).innerHTML = '*Jumlah aset tidak tersedia dipinjam'
        }else {
            document.getElementById('noted'+id).innerHTML = ''
        }

    }

    function batalkan(id) {
        const url = 'keranjang/delete/' + id
        const formDelete = $("#delete-keranjang" + id).serialize();
        swal({
            title: `Apakah anda yakin?`,
            text: 'Hapus aset ini dari keranjang',
            icon: "warning",
            buttons: true,
            dangerMode: true,
            buttonsStyling: true
        }).then((willDelete) => {

            if (willDelete) {

                $.ajax({
                    url: url,
                    type: 'post',
                    data: formDelete,
                    success: function(res) {
                        if (res.status === 101) {
                            swal({
                                title: `Gagal menghapus!`,
                                text: "Anda tidak bisa menghapus keranjang orang lain",
                                icon: "error",
                                buttons: false,
                            })
                            return false;
                        }
                        swal({
                            title: `Berhasil dihapus`,
                            text: "Aset dihapus dari keranjang",
                            icon: "success",
                            buttons: false,
                        })
                    },
                    error: function(err) {
                        swal({
                            title: `Aset sudah dihapus!`,
                            text: "Silahkan refresh halaman.",
                            icon: "error",
                            buttons: false,
                        })
                    },
                });

            }

        });
    }
</script>
