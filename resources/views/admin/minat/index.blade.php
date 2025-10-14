<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Bidang Minat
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
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss']) </x-slot>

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
            <x-widgets.breadcumb :titles="$titles = ['Bidang Minat']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Index Bidang Minat">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-success" href="{{route('minat.create')}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" x2="12" y1="8" y2="16" />
                                        <line x1="8" x2="16" y1="12" y2="12" />
                                    </svg>
                                    Tambah
                                </a>
                            </div>
                        </x-slot:before>
                        <div class="row" id="cancel-row">
                            <div class="table-responsive">
                                <table class="table table-hover data-table">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center;"><b>No</b></th>
                                            <th style="text-align:center;"><b>Bidang Minat</b></th>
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
                <script type="text/javascript">
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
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
                            ajax: "{{ route('minat.index') }}",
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
                                "zeroRecords": "Belum terdapat bidang minat terinput",
                                "lengthMenu": "Tampilkan _MENU_ data",
                                "search": "Cari",
                                "info": "Menampilkan _START_-_END_ dari _TOTAL_ data",
                                "infoFiltered": "(disaring dari _MAX_ data)",
                                "infoEmpty": "",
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
                                    data: 'minat',
                                    name: 'minat',
                                    orderable: false,
                                    searchable: false,
                                    width: "40%",
                                },

                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',
                                    width: "60%",
                                },

                            ]
                        });

                        $(document).on('click', '.delete', function() {
                            var id = $(this).attr('id');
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
                                        url: "{{ route('minat.destroy')}}",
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
                            });
                        });
                    })
                </script>
                </x-slot>
</x-base-layout>