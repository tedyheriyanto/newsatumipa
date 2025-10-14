<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Pengumuman
        </x-slot>
        <x-slot:headerFiles>
            <!-- <meta name="csrf-token" content="{{ csrf_token() }}" />

            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
            <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
            <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
            @vite(['resources/assets/js/custom.js'])
            @vite(['resources/assets/js/apps/invoice-list.js'])
            @vite(['resources/scss/light/assets/components/list-group.scss'])
            @vite(['resources/scss/light/assets/widgets/modules-widgets.scss'])
            @vite(['resources/scss/dark/assets/components/list-group.scss'])
            @vite(['resources/scss/dark/assets/widgets/modules-widgets.scss'])
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])
            @vite([
            'resources/rtl/scss/light/assets/elements/custom-pagination.scss',
            'resources/rtl/scss/dark/assets/elements/custom-pagination.scss'
            ])
            <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
            @vite(['resources/assets/js/custom.js'])
            <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
            @vite(['resources/assets/js/apps/invoice-list.js'])
            <script type="module" src="{{asset('plugins/table/datatable/datatables.js')}}"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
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
            <x-widgets.breadcumb :titles="$titles = [ route('admin.pengumuman') =>'Pengumuman']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Index Pengumuman">
                        <x-slot:before>
                            <div class="float-end">
                                <a type="button" href="{{route('admin.pengumuman.create')}}" class="btn btn-success btn-xs"><!-- https://feathericons.dev/?search=plus-square&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" x2="12" y1="8" y2="16" />
                                        <line x1="8" x2="16" y1="12" y2="12" />
                                    </svg>
                                    Tambah</a>
                                <button type="button" id="bulk_delete" name="bulk_delete" class="btn btn-danger btn-xs"><!-- https://feathericons.dev/?search=alert-triangle&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                        <line x1="12" x2="12" y1="9" y2="13" />
                                        <line x1="12" x2="12.01" y1="17" y2="17" />
                                    </svg>
                                    Hapus</button>
                            </div>
                        </x-slot:before>


                        <div class="row">
                            <div class="table-responsive">
                                <table class="table  table-hover  data-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="text-align:center;">
                                                <div class="form-check form-check-info d-block">
                                                    <input class="form-check-input btn-info" type="checkbox" id="master">
                                                </div>
                                            </th>
                                            <th style="text-align:center;"><b>No</b></th>
                                            <th style="text-align:center;"><b>Judul Pengumuman</b></th>
                                            <th style="text-align:center;"><b>Isi Pengumuman</b></th>
                                            <th style="text-align:center;"><b>Tanggal Publikasi</b></th>
                                            <th style="text-align:center;"><b>Aksi</b></th>
                                        </tr>
                                    </thead>

                                </table>
                            </div>
                        </div>
                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script>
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
                            ajax: "{{ route('admin.pengumuman') }}",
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
                                "zeroRecords": "Belum terdapat pengumuman",
                                "lengthMenu": "Tampilkan _MENU_ data",
                                "search": "Cari",
                                "info": "Menampilkan _START_-_END_ dari _TOTAL_ data",
                                "infoEmpty": "",
                                "infoFiltered": "(disaring dari _MAX_ data)",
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

                                },
                                {
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false,
                                },
                                {
                                    data: 'judul_pengumuman',
                                    name: 'judul_pengumuman',
                                    width: "25%",
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'isi_pengumuman',
                                    name: 'isi_pengumuman',
                                    width: "40%",
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'created_at',
                                    name: 'created_at',
                                    className: 'dt-body-center',
                                    width: "15%",
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',
                                    "width": "20%",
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
                                swal({
                                    title: 'Apakah anda yakin untuk menghapus data?',
                                    text: "Jika data sudah terhapus, tidak bisa dikembalikan.",
                                    icon: "warning",
                                    buttons: true,
                                    dangerMode: true
                                }).then((hapus) => {
                                    if (hapus) {
                                        $.ajax({
                                            url: "{{ route('admin.pengumuman.delete.all')}}",
                                            method: "get",
                                            data: {
                                                id: id
                                            },
                                            success: function(data) {
                                                swal({
                                                    title: 'Berhasil',
                                                    text: "Pengumuman berhasil dihapus",
                                                    icon: "success",
                                                    buttons: false,
                                                })
                                                new DataTable('.data-table').ajax.reload();
                                            },
                                            error: function(err) {
                                                swal({
                                                    title: 'Peringatan',
                                                    text: "Terjadi kesalahan, silahkan coba lagi.",
                                                    icon: "warning",
                                                    buttons: false,
                                                })
                                            }
                                        });
                                    }
                                });
                            } else {
                                swal({
                                    title: 'Tidak ada data terpilih',
                                    text: "Pilihlah paling sedikit satu data untuk dihapus",
                                    icon: "warning",
                                    buttons: false,
                                })
                            }

                        });
                    });
                </script>
                </x-slot>
</x-base-layout>