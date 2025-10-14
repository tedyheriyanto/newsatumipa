<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <link rel="stylesheet" href="{{ asset('plugins/table/datatable/datatables.css') }}">
            @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
            @vite(['resources/scss/light/assets/apps/invoice-list.scss'])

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
            <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" />
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

            <x-slot:scrollspyConfig>
                data-bs-spy="scroll" data-bs-target="#navSection" data-bs-offset="100"
                </x-slot>
                <div class="row" id="cancel-row">
                    <div class="d-flex justify-content-between">
                        <div class="mt-4">

                            <p class="fw-bolder h6 fs-5 ql-size-small text-gray">Hai, <span
                                    style="color: rgb(0, 80, 155)">{{ Auth::user()->name }}</span>👋</p>
                            <p class="fw-semibold text-gray">Daftar pengajuan peminjaman aset</p>
                        </div>
                        <div class="mt-4">
                            <button type="button"
                                class="btn border-none bg-info rounded outline-none shadow-none mb-2 text-white"
                                data-bs-toggle="modal" data-bs-target="#tambah_aset">Tambah Aset</button>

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
                    <div class="simple-pill">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active shadow-none" style="color: rgb(0, 80, 155)"
                                    id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button"
                                    role="tab" aria-controls="pills-home" aria-selected="true">
                                    <i class="fa fa-paste"></i>
                                    Pengajuan Pinjaman</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link shadow-none" style="color: rgb(0, 80, 155)"
                                    id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
                                    type="button" role="tab" aria-controls="pills-profile" aria-selected="false"> <i
                                        class="fa fa-paste"></i>
                                    Riwayat Pinjaman</button></button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab" tabindex="0">
                                <div class="col-xl-12 col-lg-12 col-sm-12 layout-top-spacing layout-spacing">
                                    <div class="widget-content widget-content-area br-8">
                                        <!-- Modal -->
                                        <table id="style-1" class="table style-1 dt-table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="checkbox-column"> Record no. </th>
                                                    <th>Nama Peminjam</th>
                                                    <th>NIM</th>
                                                    <th>Nama Aset</th>
                                                    <th>Status</th>
                                                    <th>Jumlah</th>
                                                    <th>Tanggal Pinjam</th>
                                                    <th>Tanggal Harus Kembali</th>
                                                    <th style="text-align: center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($_detail->where('status', 'Tertunda') as $item)
                                                {{-- @include('kabag.modal.tolak') --}}
                                                @include('kabag.modal.detail_pengajuan')
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            {{ $item->name }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            {{ $item->nim_nip }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="align-self-center mb-0 user-name">
                                                            {{ $item->nama_aset ?? 'None' }}
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p
                                                            class="align-self-center mb-0 user-name  {{ $item->status === 'Tertunda' ? 'text-warning' : ($item->status === 'Terverifikasi' ? 'text-info' : ($item->status === 'Selesai' ? 'text-dark' : '')) }}">
                                                            {{ $item->status === 'Tertunda' ? 'Menunggu Persetujuan' :
                                                            (
                                                            $item->status === 'Terverifikasi' ? 'Peminjaman Aset
                                                            Disetujui' : '') }}
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p class="align-self-center mb-0 user-name">
                                                            {{ $item->jumlah }}
                                                        </p>
                                                    </td>
                                                    <td>{{
                                                        \Carbon\Carbon::parse($item->tanggal_pinjam)->translatedFormat('d
                                                        F Y')
                                                        }}

                                                    </td>
                                                    <td>{{
                                                        \Carbon\Carbon::parse($item->tanggal_harus_kembali)->translatedFormat('d
                                                        F Y') }}
                                                    </td>
                                                    <td>
                                                        <a class="badge badge-light-primary text-start me-2 action-edit"
                                                            href="javascript:void(0);" data-bs-toggle="modal"
                                                            data-bs-target="#detail_pengajuan{{ $item->id }}">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        @if ($item->status === 'Tertunda')
                                                        <form class="badge badge-light-success text-start" method="POST"
                                                            action="{{ route('kabag.peminjaman.update', $item->id) }}">
                                                            {{ csrf_field() }}
                                                            <input type="text" name="status"
                                                                class="form-control rounded" autocomplete="off"
                                                                value="Disetujui" hidden="hidden">

                                                            <button type="submit" class="badge-light-success">
                                                                Setujui
                                                            </button>
                                                        </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                aria-labelledby="pills-profile-tab" tabindex="0">
                                <div class="col-xl-12 col-lg-12 col-sm-12 layout-top-spacing layout-spacing">
                                    <div class="widget-content widget-content-area br-8">
                                        <!-- Modal -->
                                        <table id="style-1" class="table style-1 dt-table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="checkbox-column"> Record no. </th>
                                                    <th>Nama Peminjam</th>
                                                    <th>NIM</th>
                                                    <th>Nama Aset</th>
                                                    <th>Status</th>
                                                    <th>Jumlah</th>
                                                    <th>Tanggal Pinjam</th>
                                                    <th>Tanggal Harus Kembali</th>
                                                    <th style="text-align: center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($_detail->where('status', '!=', 'Tertunda') as $item)
                                                {{-- @include('kabag.modal.tolak') --}}
                                                @include('kabag.modal.detail_pengajuan')
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            {{ $item->name }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            {{ $item->nim_nip }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="align-self-center mb-0 user-name">
                                                            {{ $item->nama_aset ?? 'None' }}
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p
                                                            class="align-self-center mb-0 user-name  {{ $item->status === 'Tertunda' ? 'text-warning' : ($item->status === 'Terverifikasi' ? 'text-info' : ($item->status === 'Selesai' ? 'text-dark' : '')) }}">
                                                            {{ $item->status === 'Tertunda' ? 'Menunggu Persetujuan' :
                                                            (
                                                            $item->status === 'Terverifikasi' ? 'Peminjaman Aset
                                                            Disetujui' : '') }}
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p class="align-self-center mb-0 user-name">
                                                            {{ $item->jumlah }}
                                                        </p>
                                                    </td>
                                                    <td>{{
                                                        \Carbon\Carbon::parse($item->tanggal_pinjam)->translatedFormat('d
                                                        F Y')
                                                        }}

                                                    </td>
                                                    <td>{{
                                                        \Carbon\Carbon::parse($item->tanggal_harus_kembali)->translatedFormat('d
                                                        F Y') }}
                                                    </td>
                                                    <td>
                                                        <a class="badge badge-light-primary text-start me-2 action-edit"
                                                            href="javascript:void(0);" data-bs-toggle="modal"
                                                            data-bs-target="#detail_pengajuan{{ $item->id }}">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        @if ($item->status === 'Tertunda')
                                                        <form class="badge badge-light-success text-start" method="POST"
                                                            action="{{ route('kabag.peminjaman.update', $item->id) }}">
                                                            {{ csrf_field() }}
                                                            <input type="text" name="status"
                                                                class="form-control rounded" autocomplete="off"
                                                                value="Disetujui" hidden="hidden">

                                                            <button type="submit" class="badge-light-success">
                                                                Setujui
                                                            </button>
                                                        </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!--  BEGIN CUSTOM SCRIPTS FILE  -->
                <x-slot:footerFiles>
                    <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
                    @vite(['resources/assets/js/custom.js'])
                    <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
                    <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
                    @vite(['resources/assets/js/apps/invoice-list.js'])
                    <script type="module" src="{{asset('plugins/table/datatable/datatables.js')}}"></script>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
                    <script type="text/javascript">
                        function deleteAset(id) {
                            const url = "/kepala-bagian/asset/delete/" + id;
                            swal({
                                title: `Apakah yakin untuk menghapus?`,
                                text: "Jika data sudah terhapus, tidak bisa dikembalikan.",
                                icon: "warning",
                                buttons: true,
                                dangerMode: true
                            }).then((willDelete) => {

                                if (willDelete) {
                                    $.ajax({
                                        type: "POST",
                                        beforeSend: function(xhr) {
                                            xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr(
                                                'content'))
                                        },
                                        url: url,
                                        data: $('#form-delete').serialize(),
                                        success: function(res) {
                                            location.reload();
                                        },
                                    });

                                }

                            });
                        }
                    </script>
                    <script type="module">
                        // var e;


            const c1 = $('[id=style-1]').DataTable({

                headerCallback:function(e, a, t, n, s) {
                    e.getElementsByTagName("th")[0].innerHTML=`
                    <div class="form-check form-check-primary d-block">
                        <input class="form-check-input chk-parent" type="checkbox" id="form-check-default">
                    </div>`
                },
                columnDefs:[{
                    targets:0, width:"30px", className:"", orderable:!1, render:function(e, a, t, n) {
                        return `
                        <div class="form-check form-check-primary d-block">
                            <input class="form-check-input child-chk" type="checkbox" id="form-check-default">
                        </div>`
                    }
                }],
                "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
            "<'table-responsive'tr>" +
            "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
                "oLanguage": {
                    "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                    "sInfo": "Showing page _PAGE_ of _PAGES_",
                    "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                    "sSearchPlaceholder": "Search...",
                   "sLengthMenu": "Results :  _MENU_",
                },
                "lengthMenu": [5, 10, 20, 50],
                "pageLength": 10
            });

            multiCheck(c1);

                    </script>
                    </x-slot>
                    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>
