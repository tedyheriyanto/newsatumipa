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
                <div class="d-flex justify-content-between">
                    <div class="mt-4">
                        <p class="fw-bolder h6 fs-5 ql-size-small text-gray">Hai, <span
                                style="color: rgb(0, 80, 155)">{{ Auth::user()->name }}</span>👋</p>
                        <p class="fw-semibold text-gray">Daftar riwayat peminjaman aset</p>
                    </div>
                    <div class="mt-4">
                        <button type="button"
                            class="btn border-none bg-info rounded outline-none shadow-none mb-2 text-white"
                            data-bs-toggle="modal" data-bs-target="#tambah_aset">Tambah Aset</button>
                    </div>
                </div>
                @foreach ($_get_lab_temp as $_lab)
                <div class="row" id="cancel-row">
                    <div class="col-xl-12 col-lg-12 col-sm-12 mt-2">
                        <p class="fw-bold fs-5">{{ $_lab->nama_lab }}</p>
                        <div class="widget-content widget-content-area br-8">
                            <table id="style-1" class="table style-1 dt-table-hover">
                                <thead style=" text-align: start;">
                                    <tr>
                                        <th class="checkbox-column"> Record no. </th>
                                        <th>Nama Peminjam</th>
                                        <th>NIM</th>
                                        <th>Nama Aset</th>
                                        <th>Status</th>
                                        <th>Jumlah Peminjaman</th>
                                        <th>Tanggal Peminjaman</th>
                                        <th>Tanggal Pengembalian</th>
                                        <th style="text-align: center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody style=" text-align: start;">
                                    <?php $i = 0; ?>
                                    @foreach ($_detail as $item)
                                    @if ($item->aset->laboratorium_id === $_lab->id)
                                    <?php $i += 1; ?>
                                    @include('wakildekan.modal.detail_riwayat')
                                    <tr>
                                        <td>{{ $i }}</td>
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
                                                class="align-self-center mb-0 user-name {{ $item->status === 'Terverifikasi' ? 'text-warning' :'text-info' }}">
                                                {{ $item->status === 'Terverifikasi' ? 'Belum dikembalikan'
                                                : $item->status }}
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
                                                data-bs-target="#detail_riwayat{{ $item->id }}">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endif

                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                @endforeach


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

