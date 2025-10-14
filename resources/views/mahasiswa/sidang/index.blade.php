<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Sidang Akhir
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
            </style>
            </x-slot>
            <x-widgets.breadcumb :titles="$titles = ['Sidang Akhir']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Index Pendaftaran">
                        <x-slot:before>
                            <div class="float-end">
                                <a id="daftar-sidang" type="button" class="btn btn-success" href="{{route('mahasiswa.sidang.create')}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" x2="12" y1="8" y2="16" />
                                        <line x1="8" x2="16" y1="12" y2="12" />
                                    </svg>
                                    Daftar</a>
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


                            <div id="alasan_modal" class="modal fade" role="dialog">
                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                    <div class="modal-content" style="background-color: white">

                                        <div class="modal-header">
                                            <h4 class="modal-title">Alasan Penolakan</h4>
                                        </div>
                                        <div class="modal-body">
                                            <span id="form_out"></span>
                                            <p name="alasan" id="alasan"></p>
                                            <p style="color:red">*Perbaikan dengan mengubah pendaftaran yang ada</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table  table-hover  data-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="text-align:center;"><b>No</b></th>
                                            <th style="text-align:center;"><b>Judul</b></th>
                                            <th style="text-align:center;"><b>Jadwal Pelaksanaan</b></th>
                                            <th style="text-align:center;"><b>Status Pendaftaran</b></th>
                                            <th style="text-align:center;"><b>Aksi</b></th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-group-divider">
                                    </tbody>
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
                            searching: false,
                            info: false,
                            lengthChange: false,
                            paginate: false,
                            order: false,
                            ajax: "{{ route('mahasiswa.sidang.index') }}",

                            language: {
                                "zeroRecords": "Anda belum melakukan pendaftaran",
                            },
                            columns: [{
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'judul',
                                    name: 'judul',
                                    className: 'dt-body-justify',
                                    "width": "30%",
                                    orderable: false,
                                    searchable: false,
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'detail',
                                    name: 'detail',
                                    "width": "21%",
                                    orderable: false,
                                    searchable: false,
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'status',
                                    name: 'status',
                                    "width": "14%",
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-center',
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },

                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false,
                                    "width": "35%",
                                    className: 'dt-center',
                                },

                            ]
                        });
                    })

                    $(document).on('click', '.delete', function() {
                        var id = $(this).attr('id');
                        Swal.fire({
                            title: 'Apakah anda yakin?',
                            text: "Jika data sudah terhapus, tidak bisa dikembalikan.",
                            icon: "warning",
                            confirmButtonText: "Ya",
                            cancelButtonText: "Tidak",
                            showCancelButton: true,
                            confirmButtonColor: "#28A745",
                            cancelButtonColor: "#d33",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{route('mahasiswa.destroy')}}",
                                    method: "get",
                                    data: {
                                        id: id
                                    },
                                    success: function(res) {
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
                                })
                            }
                        });

                    });

                    $(document).on('click', '.alasan', function() {
                        var id = $(this).attr("id");
                        $.ajax({
                            url: "{{route('mahasiswa.alasan')}}",
                            method: 'get',
                            data: {
                                id: id
                            },
                            dataType: 'json',
                            success: function(data) {
                                $('#alasan').html(data.alasan);
                                $('#alasan_id').val(id);
                                $('#alasan_modal').modal('show');
                            },
                            beforeSend: function() {
                                $('#' + id).html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu</span>');
                                $('#' + id).prop('disabled', true);
                                setTimeout(function() {
                                    $('#' + id).html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="12" cy="12" r="10" /><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" /><line x1="12" x2="12.01" y1="17" y2="17" /></svg>Alasan');
                                    $('#' + id).prop('disabled', false);
                                }, 3000);
                            },
                            error: function() {
                                Swal.fire({
                                    title: 'Peringatan',
                                    text: "Terjadi kesalahan, silahkan coba lagi.",
                                    icon: "warning",
                                    showConfirmButton: false,
                                    timer: 2500
                                })
                                $('#' + id).html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="12" cy="12" r="10" /><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" /><line x1="12" x2="12.01" y1="17" y2="17" /></svg>Alasan');
                                $('#' + id).prop('disabled', false);
                            }
                        })
                    });
                </script>

                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>