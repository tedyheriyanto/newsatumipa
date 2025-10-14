<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <meta name="csrf-token" content="{{ csrf_token() }}" />

            <link rel="stylesheet" href="{{ asset('plugins/table/datatable/datatables.css') }}">
            @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
            @vite(['resources/scss/light/assets/apps/invoice-list.scss'])
            @vite(['resources/scss/light/assets/components/modal.scss'])
            <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" />
            @vite(['resources/scss/dark/assets/components/modal.scss'])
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
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

            <x-slot:scrollspyConfig>
                data-bs-spy="scroll" data-bs-target="#navSection" data-bs-offset="100"
                </x-slot>
                <div class="row" id="cancel-row">
                    <div class="mt-4">
                        @if (Session::has('status'))
                            <p class="alert alert-info">{{ Session::get('status') }}</p>
                        @endif
                        @if (Session::has('status-err'))
                            <p class="alert alert-danger">{{ Session::get('status-err') }}</p>
                        @endif
                    </div>
                    <div class="col-xl-12 col-lg-12 col-sm-12 layout-top-spacing layout-spacing">
                        <div class="widget-content widget-content-area br-8">
                       

                            <!-- Modal -->

                            <table id="style-1" class="table style-1 dt-table-hover" style="text-align: center">
                                <thead>
                                    <tr>
                                        <th class="checkbox-column"> Record no. </th>
                                        <th>Nama Peminjam</th>
                                        <th>Nama Ruangan</th>
                                        <th>Kode Ruangan</th>
                                        <th>Jenis Gedung</th>
                                        <th>Syarat</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Selesai Pinjam</th>
                                        <th>Pembatalan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ruangan as $item)
                                    @include('dosen.modal.syarat')
                                        <tr>
                                            <td class="checkbox-column"> {{ $loop->iteration }} </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    {{ $item->user->name }}
                                                </div>
                                            </td>
                                            <td>
                                                <p class="align-self-center mb-0 user-name">
                                                    {{ $item->ruangan->nama_ruangan }}
                                                </p>
                                            </td>
                                            <td>
                                                <p class="align-self-center mb-0 user-name">
                                                    {{ $item->ruangan->kode_ruangan }}
                                                </p>
                                            </td>
                                            <td>
                                                <p class="align-self-center mb-0 user-name">
                                                    {{ $item->ruangan->jenis_gedung }}
                                                </p>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                data-bs-target="#syarat{{ $item->id }}" class="badge badge-light-success"> <i
                                                    class="fas fa-eye"></i> Syarat</a>
                                               
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($item->mulai)->translatedFormat('d F Y | H:i') }}

                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($item->selesai)->translatedFormat('d F Y | H:i') }}
                                            </td> 
                                            <td style="text-align: center">
                                                <form class="badge badge-light-danger text-start" id="form-delete"
                                                method="POST"action="javascript:void(0)">
                                                @csrf
                                                <a class="badge-light-danger" href="javascript:void(0);"
                                                    onclick="tolakStatus({{ $item->id }})">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                </a>
                                                </form>
                                            </td>                           
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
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
                        function updateStatus(id) {
                            $.ajax({
                                url: "/tata-usaha/peminjaman-ruangan/terima/" + id,
                                type: "POST",

                                data: {
                                    _token: "{{ csrf_token() }}",
                                    status: "setuju"
                                },
                                success: function(res) {
                                    if (res.status === 101) {
                                        swal({
                                            title: `Gagal`,
                                            text: "Masukkan data dengan format yang benar!",
                                            icon: "error",
                                            buttons: false,
                                        })
                                    } else {
                                        swal({
                                            title: `Berhasil`,
                                            text: "Status berhasil diubah",
                                            icon: "success",
                                            buttons: false,
                                        })
                                        setTimeout(function() {
                                            location.reload()
                                        }, 1950);

                                    }
                                    $("#closeModal").click();
                                    document.getElementById('submit').disabled = false;
                                },
                                error: function(xhr) {
                                    alert("Error updating status.");
                                }
                            });
                        }
                    </script>
                    <script type="text/javascript">
                        function tolakStatus(id) {
                            const url = "daftar-peminjaman/cancel/" + id;
                            swal({
                                title: `Apakah anda yakin untuk menghapus pengajuan?`,
                                text: "Jika data sudah dihapus, tidak bisa dikembalikan.",
                                icon: "warning",
                                buttons: true,
                                dangerMode: true
                            }).then((result) => {

                                if (result) {
                                    $.ajax({
                                        type: "POST",
                                        beforeSend: function(xhr) {
                                            xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr(
                                                'content'))
                                        },
                                        url: url,
                                        data: $('#form-delete').serialize(),
                                        success: function(res) {
                                            swal({
                                                title: `Berhasil`,
                                                text: "Pembatalan berhasil dilakukan.",
                                                icon: "success",
                                                buttons: false,
                                            })
                                            setTimeout(function() {
                                            location.reload()
                                        }, 1950);
                                        },error: function(err) {
                                            swal({
                                                title: `Peringatan`,
                                                text: "Terjadi Kesalahan.",
                                                icon: "warning",
                                                buttons: false,
                                            })
                                        }
                                    });

                                }

                            });
                        }
                    </script>
                    <script type="module">
            // var e;
            const c1 = $('#style-1').DataTable({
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
