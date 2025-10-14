<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Data Dosen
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
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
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
            <x-widgets.breadcumb :titles="$titles = [ 'Data Dosen']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Index Data Dosen">
                        <x-slot:before>
                            <div class="float-end">
                                <a type="button" data-bs-toggle="modal" data-bs-target="#create" class="btn btn-success btn-xs">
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
                        {{--modal tambah--}}
                        <div class="modal fade" id="create" aria-hidden="true">
                            <div class="modal-dialog">

                                <div class="modal-content bg-white">
                                    <form method="POST" id="tambah-dosen" action="{{ route('superadmin.data.dosen.store') }}">
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="modelHeading">Tambah Dosen</h4>
                                        </div>
                                        <div class="modal-body">
                                            {{csrf_field()}}
                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Nama Dosen</label>
                                                <input type="text" class="form-control" id="name" name="name" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">NIP/NIDK</label>
                                                <input type="text" class="form-control" id="nip" name="nip" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Jabatan Fungsional</label>
                                                <select class="form-select-lg form-select" name="jabatan" id="jabatan" required>
                                                    <option value="">-- Pilih --</option>
                                                    <option value="Guru Besar">Guru Besar</option>
                                                    <option value="Lektor Kepala">Lektor Kepala</option>
                                                    <option value="Lektor">Lektor</option>
                                                    <option value="Asisten Ahli">Asisten Ahli</option>
                                                    <option value="Tenaga Pengajar">Tenaga Pengajar</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Prodi</label>
                                                <select class="form-select-lg form-select" name="prodi" id="prodi" required>
                                                    <option value="">-- Pilih --</option>
                                                    <option value="1">Sistem Informasi</option>
                                                    <option value="2">Rekayasa Sistem Komputer</option>
                                                    <option value="3">S1 Kimia</option>
                                                    <option value="4">S2 Kimia</option>
                                                    <option value="5">Biologi</option>
                                                    <option value="6">Fisika</option>
                                                    <option value="7">Geofisika</option>
                                                    <option value="8">Matematika</option>
                                                    <option value="9">Statistika</option>
                                                    <option value="10">Ilmu Kelautan</option>
                                                </select>
                                            </div>
                                            <div class="modal-footer">

                                                <button type="submit" id="submit-button" class="btn btn-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                                        <polyline points="17 21 17 13 7 13 7 21" />
                                                        <polyline points="7 3 7 8 15 8" />
                                                    </svg>
                                                    Simpan
                                                </button>
                                            </div>

                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>

                        {{--modal edit--}}
                        <div id="edit-dosen" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content" style="background-color: white">
                                    <form method="POST" id="form-edit" action="{{ route('superadmin.data.dosen.update')}}">
                                        {{csrf_field()}}
                                        <div class="modal-header">
                                            <h4 class="modal-title">Ubah Data Dosen</h4>
                                        </div>
                                        <div class="modal-body">

                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Nama Dosen</label>
                                                <input type="text" class="form-control" name="name_edit" id="name_edit" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">NIP/NIDK</label>
                                                <input type="text" class="form-control" name="nip_edit" id="nip_edit" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Jabatan Fungsional</label>
                                                <select class="form-select-lg form-select" name="jabatan_edit" id="jabatan_edit" required>
                                                    <option value="Guru Besar">Guru Besar</option>
                                                    <option value="Lektor Kepala">Lektor Kepala</option>
                                                    <option value="Lektor">Lektor</option>
                                                    <option value="Asisten Ahli">Asisten Ahli</option>
                                                    <option value="Tenaga Pengajar">Tenaga Pengajar</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Prodi</label>
                                                <select class="form-select-lg form-select" name="prodi_edit" id="prodi_edit">
                                                    <option value="1">Sistem Informasi</option>
                                                    <option value="2">Rekayasa Sistem Komputer</option>
                                                    <option value="3">S1 Kimia</option>
                                                    <option value="4">S2 Kimia</option>
                                                    <option value="5">Biologi</option>
                                                    <option value="6">Fisika</option>
                                                    <option value="7">Geofisika</option>
                                                    <option value="8">Matematika</option>
                                                    <option value="9">Statistika</option>
                                                    <option value="10">Ilmu Kelautan</option>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" id="ubah-tombol" class="btn btn-warning">
                                                    <input type="hidden" name="dosen_id" id="dosen_id" />
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                                        <polyline points="17 21 17 13 7 13 7 21" />
                                                        <polyline points="7 3 7 8 15 8" />
                                                    </svg>
                                                    Simpan
                                                </button>
                                            </div>

                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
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
                                            <th style="text-align:center;"><b>Nama</b></th>
                                            <th style="text-align:center;"><b>NIP/NIDK</b></th>
                                            <th style="text-align:center;"><b>Program Studi</b></th>
                                            <th style="text-align:center;"><b>Jabatan Fungsional</b></th>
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
                            ajax: "{{ route('superadmin.data.dosen.index') }}",
                            order: [
                                [7, 'desc']
                            ],
                            preDrawCallback: function(settings) {
                                var searching = $(this).closest('.dataTables_wrapper').find('.dataTables_filter');
                                var length = $(this).closest('.dataTables_wrapper').find('.dataTables_length');
                                searching.toggle(this.api().page.info().recordsTotal > 10);
                                length.toggle(this.api().page.info().recordsTotal > 0);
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
                                    data: 'nama_dosen',
                                    name: 'nama_dosen',
                                    width: "25%",
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'nip_nidk',
                                    name: 'nip_nidk',
                                    width: "15%",
                                },
                                {
                                    data: 'prodi',
                                    name: 'prodi',
                                    className: 'dt-body-center',
                                    width: "15%",
                                },
                                {
                                    data: 'jabatan_fungsional',
                                    name: 'jabatan_fungsional',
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
                                {
                                    data: 'updated_at',
                                    name: 'updated_at',
                                    visible: false,
                                    searchable: false,
                                },


                            ]
                        });
                    })

                    $(document).ready(function() {
                        $("#submit-button").click(function() {
                            var form = $(this).closest('form');
                            var isValid = true;

                            // Check if any input fields are empty
                            form.find(':input').each(function() {
                                if ($(this).prop('required') && $(this).val() === '') {
                                    isValid = false;
                                    return false; // Break out of the each loop
                                }
                            });

                            // If the form data is valid, submit the form
                            if (isValid) {
                                var btn = $(this);
                                btn.html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu...</span>');
                                btn.prop('disabled', true);
                                form.submit();
                            } else {
                                // Show an error message to the user, e.g., "Please fill out all required fields"
                            }
                        });
                    });

                    $(document).on('click', '.edit', function() {
                        var id = $(this).attr("id");
                        $.ajax({
                            url: "{{route('superadmin.data.dosen.edit')}}",
                            method: 'get',
                            data: {
                                id: id
                            },
                            dataType: 'json',
                            success: function(data) {
                                $('#dosen_id').val(id);
                                $('#name_edit').val(data.name);
                                $('#nip_edit').val(data.nip);
                                $('#jabatan_edit').val(data.jabatan);
                                $('#prodi_edit').val(data.prodi);
                                $('#edit-dosen').modal('show');
                            },
                            beforeSend: function() {
                                $('#' + id).html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu</span>');
                                $('#' + id).prop('disabled', true);
                                setTimeout(function() {
                                    $('#' + id).html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M12 20h9" /><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" /></svg>Ubah');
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
                                $('#' + id).html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M12 20h9" /><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" /></svg>Ubah');
                                $('#' + id).prop('disabled', false);
                            }
                        })
                    });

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
                                            url: "{{ route('superadmin.data.dosen.destroy')}}",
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
                </script>
                </x-slot>
</x-base-layout>