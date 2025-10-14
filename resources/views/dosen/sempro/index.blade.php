@if (Route::currentRouteName() === 'dosen.index.sempro')
<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Seminar Proposal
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
            @vite(['resources/scss/dark/assets/elements/alert.scss'])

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
            </x-slot>
            <x-widgets.breadcumb :titles="$titles = ['Seminar Proposal']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif

                <div class="col-md-12">
                    <x-widgets.card-primary title="Index Penilaian">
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

                            <div class="table-responsive">
                                <table class="table  table-hover  data-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="text-align:center;"><b>No</b></th>
                                            <th style="text-align:center;"><b>Nama</b></th>
                                            <th style="text-align:center;"><b>NIM</b></th>
                                            <th style="text-align:center;"><b>Judul</b></th>
                                            <th style="text-align:center;"><b>Detail Pelaksanaan</b></th>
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
                            ajax: "{{ route('dosen.index.sempro') }}",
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
                                "zeroRecords": "Tidak ada seminar proposal yang perlu dinilai",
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
                                    data: 'nama',
                                    name: 'nama',
                                    width: "15%",
                                },
                                {
                                    data: 'nim',
                                    name: 'nim',
                                    width: "10%"
                                },
                                {
                                    data: 'judul',
                                    name: 'judul',
                                    className: 'dt-body-justify',
                                    width: "25%",
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'detail',
                                    name: 'detail',
                                    className: 'dt-center',
                                    width: "25%",
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-center',
                                    width: "25%",
                                },

                            ]
                        });
                    })
                </script>

                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>
@elseif(Route::currentRouteName() === 'dosen.index.riwayat.sempro')
<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Seminar Proposal
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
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
            @vite(['resources/scss/dark/assets/elements/alert.scss'])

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
            </x-slot>
            <x-widgets.breadcumb :titles="$titles = ['Seminar Proposal']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif

                <div class="col-md-12">
                    <x-widgets.card-primary title="Riwayat Penilaian">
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

                            <div class="table-responsive">
                                <table class="table  table-hover  data-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="text-align:center;"><b>No</b></th>
                                            <th style="text-align:center;"><b>Nama</b></th>
                                            <th style="text-align:center;"><b>NIM</b></th>
                                            <th style="text-align:center;"><b>Judul</b></th>
                                            <th style="text-align:center;"><b>Jadwal Pelaksanaan</b></th>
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
                            ajax: "{{ route('dosen.index.riwayat.sempro') }}",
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
                                "zeroRecords": "Tidak ada riwayat penilaian seminar proposal",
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
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false,

                                },
                                {
                                    data: 'nama',
                                    name: 'nama',
                                    width: "15%",
                                },
                                {
                                    data: 'nim',
                                    name: 'nim',
                                    width: "10%"
                                },
                                {
                                    data: 'judul',
                                    name: 'judul',
                                    className: 'dt-body-justify',
                                    width: "25%",
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'detail',
                                    name: 'detail',
                                    className: 'dt-center',
                                    width: "25%",
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-center',
                                    width: "25%",
                                },

                            ]
                        });
                    })
                </script>

                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>
@endif