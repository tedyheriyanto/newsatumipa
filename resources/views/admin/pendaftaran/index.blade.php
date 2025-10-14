@if (Route::currentRouteName() === 'admin.index.judul')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Judul
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <!-- Datatables -->
            <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-1.13.8/fh-3.4.0/datatables.min.css" rel="stylesheet">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-1.13.8/fh-3.4.0/datatables.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.7.0.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <!-- Ajax -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])
            </x-slot>
            <style>
                div.dataTables_wrapper div.dataTables_processing {
                    background-color: transparent;
                    border-color: transparent;
                    box-shadow: none;
                    position: fixed;
                    padding-left: 25%;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                }

                .page-item .page-link {
                    box-shadow: none;
                    color: black;
                    border-radius: 25px;
                }

                .page-item.active .page-link {
                    color: #fff;
                    background-color: #6c757d;
                    border-color: #6c757d;
                    box-shadow: none;
                    border-radius: 25px;
                }
            </style>
            <x-widgets.breadcumb :titles="$titles = ['Judul Tugas Akhir']" />
            <div class="row layout-top-spacing">
                <div class="col-md-12">
                    <x-widgets.card-primary title="Index Pendaftaran">
                        <x-slot:before>
                        </x-slot:before>

                        <div class="row" id="cancel-row">
                            <div class="mt-4">
                                @if (Session::has('status'))
                                <p class="alert alert-info">{{ Session::get('status') }}</p>
                                @endif
                                @if (Session::has('status-err'))
                                <p class="alert alert-danger">{{ Session::get('status-err') }}</p>
                                @endif
                            </div>

                            <table class="table display  table-hover  data-table ">
                                <thead class="table-light">
                                    <tr>

                                        <th style="text-align:center;"><b>No</b></th>
                                        <th style="text-align:center;"><b>Nama</b></th>
                                        <th style="text-align:center;"><b>NIM</b></th>
                                        <th style="text-align:center;"><b>Judul</b></th>
                                        <th style="text-align:center;"><b>Tanggal Pendaftaran</b></th>
                                        <th style="text-align:center;"><b>Status Pendaftaran</b></th>
                                        <th style="text-align:center;"><b>Aksi</b></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </x-widgets.card-primary>
                </div>
            </div>
            <!--  BEGIN CUSTOM SCRIPTS FILE  -->
            <x-slot:footerFiles>


                <script type="text/javascript">
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $(function() {
                        new DataTable('.data-table', {
                            processing: true,
                            serverSide: true,
                            // scrollX: true,
                            pagingType: 'first_last_numbers',
                            fixedHeader: {
                                header: true,
                                headerOffset: 70
                            },
                            ajax: "{{ route('admin.index.judul') }}",
                            order: false,
                            preDrawCallback: function(settings) {
                                var searching = $(this).closest('.dataTables_wrapper').find('.dataTables_filter');
                                var length = $(this).closest('.dataTables_wrapper').find('.dataTables_length');
                                searching.toggle(this.api().page.info().recordsTotal > 10);
                                length.toggle(this.api().page.info().recordsTotal > 10);
                                var pagination = $(this).closest('.dataTables_wrapper').find('.dataTables_paginate');
                                pagination.toggle(this.api().page.info().pages > 1);
                            },
                            language: {
                                "zeroRecords": "Belum terdapat pendaftaran judul tugas akhir",
                                "lengthMenu": "Tampilkan _MENU_ data",
                                "search": "Cari",
                                "info": "Menampilkan _START_-_END_ data dari _TOTAL_ data",
                                "infoEmpty": "",
                                "infoFiltered": "(disaring dari _MAX_ data)",
                                "paginate": {
                                    "first": '<<',
                                    "last": '>>',
                                },
                            },
                            columns: [{
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',

                                },
                                {
                                    data: 'nama',
                                    name: 'nama',
                                    "width": "15%",

                                },
                                {
                                    data: 'nim',
                                    name: 'nim',
                                    "width": "15%",
                                    className: 'dt-body-center',

                                },
                                {
                                    data: 'judul',
                                    name: 'judul',
                                    "width": "30%",
                                    className: 'dt-body-justify',
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'created_at',
                                    name: 'created_at',
                                    className: 'dt-body-center',
                                    "width": "20%",

                                },
                                {
                                    data: 'status',
                                    name: 'status',
                                    "width": "10%",
                                    className: 'dt-body-center',
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',
                                    "width": "10%",
                                },

                            ]
                        });
                    })
                </script>

                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>
@elseif (Route::currentRouteName() === 'admin.index.penerimaan.judul')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Riwayat
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <!-- Datatables -->
            <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-1.13.8/fh-3.4.0/datatables.min.css" rel="stylesheet">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-1.13.8/fh-3.4.0/datatables.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.7.0.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <!-- Ajax -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])

            </x-slot>
            <style>
                div.dataTables_wrapper div.dataTables_processing {
                    background-color: transparent;
                    border-color: transparent;
                    box-shadow: none;
                    position: fixed;
                    padding-left: 25%;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                }

                .page-item .page-link {
                    box-shadow: none;
                    color: black;
                    border-radius: 25px;
                }

                .page-item.active .page-link {
                    color: #fff;
                    background-color: #6c757d;
                    border-color: #6c757d;
                    box-shadow: none;
                    border-radius: 25px;
                }
            </style>
            <x-widgets.breadcumb :titles="$titles = [ 'Judul Tugas Akhir']" />
            <div class="row layout-top-spacing">
                <div class="col-md-12">
                    <x-widgets.card-primary title="Index Penerimaan">
                        <x-slot:before>
                            <div class="float-end">
                                <button type="button" id="bulk_delete" name="bulk_delete" class="btn btn-danger btn-xs">
                                    <svg viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M10 12V17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M14 12V17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M4 7H20" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        </x-slot:before>

                        <div class="row" id="cancel-row">
                            <div class="mt-4">
                                @if (Session::has('status'))
                                <p class="alert alert-info">{{ Session::get('status') }}</p>
                                @endif
                                @if (Session::has('status-err'))
                                <p class="alert alert-danger">{{ Session::get('status-err') }}</p>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="table  table-hover  data-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="text-align:center;">
                                                <div class=" form-check form-check-info d-block">
                                                    <input class="form-check-input btn-info" type="checkbox" id="master">

                                                </div>
                                            </th>
                                            <th style="text-align:center;"><b>No</b></th>
                                            <th style="text-align:center;"><b>Nama</b></th>
                                            <th style="text-align:center;"><b>NIM</b></th>
                                            <th style="text-align:center;"><b>Judul</b></th>
                                            <th style="text-align:center;"><b>Dosen Penguji</b></th>
                                            <th style="text-align:center;"><b>Status Pendaftaran</b></th>
                                            <th style="text-align:center;"><b>Aksi</b></th>

                                        </tr>
                                    </thead>

                                </table>
                            </div>
                        </div>
                    </x-widgets.card-primary>
                </div>
            </div>
            <!--  BEGIN CUSTOM SCRIPTS FILE  -->
            <x-slot:footerFiles>


                <script type="text/javascript">
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $(function() {
                        new DataTable('.data-table', {
                            processing: true,
                            serverSide: true,
                            pagingType: 'first_last_numbers',
                            fixedHeader: {
                                header: true,
                                headerOffset: 70
                            },
                            preDrawCallback: function(settings) {
                                var searching = $(this).closest('.dataTables_wrapper').find('.dataTables_filter');
                                var length = $(this).closest('.dataTables_wrapper').find('.dataTables_length');
                                searching.toggle(this.api().page.info().recordsTotal > 10);
                                length.toggle(this.api().page.info().recordsTotal > 10);
                                var pagination = $(this).closest('.dataTables_wrapper').find('.dataTables_paginate');
                                pagination.toggle(this.api().page.info().pages > 1);
                            },
                            ajax: "{{ route('admin.index.penerimaan.judul') }}",
                            order: false,
                            language: {
                                "zeroRecords": "Belum terdapat pendaftaran judul yang telah diterima",
                                "lengthMenu": "Tampilkan _MENU_ data",
                                "search": "Cari:",
                                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                                "infoFiltered": "(Disaring dari _MAX_ data)",
                                "infoEmpty": "",
                                "paginate": {
                                    "first": '<<',
                                    "last": '>>',
                                },
                            },
                            columns: [{
                                    data: 'checkbox',
                                    name: 'checkbox',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',
                                },
                                {
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',
                                },
                                {
                                    data: 'nama',
                                    name: 'nama',
                                    "width": "15%",
                                },
                                {
                                    data: 'nim',
                                    name: 'nim',
                                    "width": "15%",
                                    className: 'dt-body-center',
                                },
                                {
                                    data: 'judul',
                                    name: 'judul',
                                    "width": "30%",
                                    className: 'dt-body-justify',
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'penguji',
                                    name: 'penguji',
                                    "width": "20%",
                                },
                                {
                                    data: 'status',
                                    name: 'status',
                                    "width": "10%",
                                    className: 'dt-body-center',
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',
                                    "width": "10%",
                                },

                            ]
                        });
                    })
                    $(document).ready(function() {
                        $('#master').on('click', function(e) {
                            if ($(this).is(':checked', true)) {
                                $(".student_checkbox").prop('checked', true);
                            } else {
                                $(".student_checkbox").prop('checked', false);
                            }
                        });

                        $('#bulk_delete').on('click', function() {
                            var id = [];
                            $('.student_checkbox:checked').each(function() {
                                id.push($(this).val());
                            });
                            if (id.length > 0) {
                                Swal.fire({
                                    title: 'Apakah anda yakin?',
                                    text: 'Jika data sudah terhapus, tidak bisa dikembalikan',
                                    icon: "warning",
                                    confirmButtonText: "Ya",
                                    cancelButtonText: "Tidak",
                                    showCancelButton: true,
                                    confirmButtonColor: "#28A745",
                                    cancelButtonColor: "#d33",
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        $.ajax({
                                            url: "{{ route('admin.destroy.penerimaan.judul')}}",
                                            method: "get",
                                            data: {
                                                id: id
                                            },
                                            success: function(data) {
                                                Swal.fire({
                                                    title: 'Berhasil',
                                                    text: "Data berhasil dihapus",
                                                    icon: "success",
                                                    showConfirmButton: false,
                                                    timer: 2500
                                                })
                                                new DataTable('.data-table').ajax.reload();
                                            },
                                            error: function(err) {
                                                Swal.fire({
                                                    title: 'Peringatan',
                                                    text: "Terjadi kesalahan, silahkan coba lagi.",
                                                    icon: "warning",
                                                    showConfirmButton: false,
                                                    timer: 2500
                                                })
                                            }
                                        });
                                    }
                                })
                            } else {
                                Swal.fire({
                                    title: 'Tidak ada data terpilih',
                                    text: "Pilihlah paling sedikit satu data untuk dihapus",
                                    icon: "warning",
                                    showConfirmButton: false,
                                })
                            }
                        });
                    });

                    // $('#nim').on('change', function() {
                    //     var nim = $(this).val();
                    //     $.ajax({
                    //         url: "/administrator/nim/get-data",
                    //         type: "POST",
                    //         data: {
                    //             _token: "{{ csrf_token() }}",
                    //             nim: nim
                    //         },
                    //         success: function(data) {
                    //             $("#nama").val(data.nama);
                    //         },
                    //         error: function() {
                    //             swal({
                    //                 title: "NIM Salah",
                    //                 text: "Periksa kembali NIM anda",
                    //                 icon: "error",
                    //                 buttons: false,
                    //             });
                    //             $("#nim").val('');
                    //         }
                    //     });

                    // });
                </script>
                </x-slot>
</x-base-layout>
@endif