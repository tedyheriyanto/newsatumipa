@if (Route::currentRouteName() === 'admin.show.judul')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Pendaftaran Judul
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
            @vite(['resources/assets/js/custom.js'])
            <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
            @vite(['resources/assets/js/apps/invoice-list.js'])
            <script type="module" src="{{asset('plugins/table/datatable/datatables.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
            @vite(['resources/rtl/scss/light/assets/elements/custom-pagination.scss', 'resources/rtl/scss/dark/assets/elements/custom-pagination.scss'])
            <style>
                pre {
                    font-size: 14px;
                    color: #212529;
                    margin: 0;
                    font-family: Nunito, sans-serif;

                }

                .jdl {
                    white-space: pre-wrap;
                    text-indent: -157px;
                    padding-left: 157px;
                }

                .lampiran:hover {
                    text-decoration: underline;
                }

                .ck-editor__editable {
                    min-height: 150px;
                }

                .alasan {
                    display: inline-block;
                    color: red !important;
                }

                p {

                    color: red;
                }

                /* ol {
                    display: inline-block;
                    color: red;
                }

                ul {
                    display: inline-block;
                } */
            </style>
            </x-slot>

            <x-widgets.breadcumb :titles="$titles = ['Pendaftaran Judul']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif

                <div id="alasan_modal" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content" style="background-color: white">
                            <form method="post" id="form_alasan">
                                <div class="modal-header">
                                    <h4 class="modal-title">Alasan Penolakan</h4>
                                </div>
                                <div class="modal-body">
                                    {{csrf_field()}}
                                    <span id="form_out"></span>
                                    <div class="form-group">
                                        @foreach($daftar as $jdl)
                                        <textarea class="form-control" placeholder="Masukkan alasan" name="alasan" id="alasan">{{$jdl->alasan_penolakan}}</textarea>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" name="alasan_id" id="alasan_id" value="" />
                                    <button type="submit" id="action_alasan" class="btn btn-info">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                            <polyline points="17 21 17 13 7 13 7 21" />
                                            <polyline points="7 3 7 8 15 8" />
                                        </svg>
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div id="diterima" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content" style="background-color: white">
                            <form method="post" id="form_diterima">
                                <div class="modal-header">
                                    <h4 class="modal-title">Input Dosen</h4>
                                </div>
                                <div class="modal-body">
                                    {{csrf_field()}}
                                    <span id="form_berhasil"></span>
                                    <div class=" form-group">
                                        <label for="recipient-name" class="col-form-label">Dosen Penguji 1</label>
                                        <select class="form-select-lg form-select" name="dosuji1" id="dosuji1" required>
                                            <option value="">Pilih Dosen</option>
                                            @foreach ($dosen as $dsn)
                                            <option value="{{$dsn->id}}">{{$dsn->nama_dosen}}</option>
                                            @endforeach
                                        </select>

                                    </div>

                                    <div class="form-group">
                                        <label for="recipient-name" class="col-form-label">Dosen Penguji 2</label>
                                        <select class="form-select-lg form-select" name="dosuji2" id="dosuji2" required>
                                            <option value="">Pilih Dosen</option>
                                            @foreach ($dosen as $dsn)
                                            <option value="{{$dsn->id}}">{{$dsn->nama_dosen}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" name="penguji_id" id="penguji_id" value="" />
                                    <button type="submit" id="action_uji" class="btn btn-info">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                            <polyline points="17 21 17 13 7 13 7 21" />
                                            <polyline points="7 3 7 8 15 8" />
                                        </svg>
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <div class="col-md-12">
                    <x-widgets.card-primary title="Detail">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-info" href="{{ route('admin.index.judul') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>
                        @foreach($daftar as $jdl)
                        <ul class="list-group list-group-light">
                            <li class="list-group-item border-0">
                                <pre>Nama                           : {{Str::title($jdl->mahasiswa->nama_lengkap)}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>NIM                              : {{$jdl->mahasiswa->nim}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre class="jdl">Judul                            : {{$jdl->judul}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Bidang Minat               : {{$jdl->bidang_minat->minat}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 1             : {{$jdl->dosen_pembimbing_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 2             : {{$jdl->dosen_pembimbing_2->nama_dosen}}</pre>
                            </li>

                            <li class="list-group-item border-0">
                                <pre>Tanggal Pendaftaran  : {{$jdl->created_at->translatedFormat('d F Y')}}</pre>
                            </li>
                            @if ($jdl->alasan_penolakan !== null)
                            <li class="list-group-item border-0">
                                <pre>Alasan Penolakan       : <div class="alasan">{!!$jdl->alasan_penolakan!!}</div></pre>
                            </li>
                            @endif
                            @if ($jdl->lampiran !== null)
                            <li class="list-group-item border-0">
                                Lampiran &emsp;&emsp;&emsp;&emsp;&emsp;&ensp;:
                                @foreach (json_decode($jdl->lampiran) as $index => $file)
                                <a class="lampiran link-primary pb-2" type="button" data-bs-toggle="modal" title="{{$file}}" data-bs-target="#exampleModal{{ $index }}">{!! $file !!}</a> <br> &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;
                                <?php
                                $extension = collect(explode('.', $file))->last();
                                ?>
                                @if (strtolower($extension) === 'pdf')
                                <div class="modal fade" id="exampleModal{{ $index }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent">
                                            <div class="modal-body">
                                                <object class="rounded" data="{{ asset('uploads/Assets/'.$file) }}" width="760" height="550"></object>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                @elseif (strtolower($extension) === 'png')
                                <div class="modal fade" id="exampleModal{{ $index }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" style="width: auto;">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent;  ">
                                            <div class="modal-body text-center">
                                                <img class="img-fluid rounded" src="{{asset('uploads/Assets/'.$file)}}">
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                @elseif (strtolower($extension) === 'jpg' || strtolower($extension) === 'jpeg')
                                <div class="modal fade" id="exampleModal{{ $index }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" style="width: auto;">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent;  ">
                                            <div class="modal-body text-center">
                                                <img class="img-fluid rounded" src="{{asset('uploads/Assets/'.$file)}}">
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </li>
                            @endif
                        </ul>
                        @endforeach
                    </x-widgets.card-primary>
                    <br>
                    @if ($jdl->alasan_penolakan !== null)
                    <div class="float-end">
                        <a class="btn btn-success terima" id="{{$jdl->id}}">
                            <svg viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M4 12.6111L8.92308 17.5L20 6.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </svg>
                            Terima
                        </a>
                        <a class="btn btn-danger tolak" id="{{$jdl->id}}">
                            <svg fill="#ffffff" viewBox="0 0 180.00 260.00" data-name="Layer 1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" transform="rotate(0)" stroke="#ffffff" stroke-width="0.002">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="1.2"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <title></title>
                                    <path d="M114,100l49-49a9.9,9.9,0,0,0-14-14L100,86,51,37A9.9,9.9,0,0,0,37,51l49,49L37,149a9.9,9.9,0,0,0,14,14l49-49,49,49a9.9,9.9,0,0,0,14-14Z"></path>
                                </g>
                            </svg>
                            Ubah
                        </a>
                    </div>
                    @else
                    <div class="float-end">
                        <a class="btn btn-success terima" id="{{$jdl->id}}">
                            <svg viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M4 12.6111L8.92308 17.5L20 6.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </svg>
                            Terima
                        </a>
                        <a class="btn btn-danger tolak" id="{{$jdl->id}}">
                            <svg fill="#ffffff" viewBox="0 0 180.00 260.00" data-name="Layer 1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" transform="rotate(0)" stroke="#ffffff" stroke-width="0.002">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="1.2"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <title></title>
                                    <path d="M114,100l49-49a9.9,9.9,0,0,0-14-14L100,86,51,37A9.9,9.9,0,0,0,37,51l49,49L37,149a9.9,9.9,0,0,0,14,14l49-49,49,49a9.9,9.9,0,0,0,14-14Z"></path>
                                </g>
                            </svg>
                            Tolak
                        </a>
                    </div>
                    @endif

                </div>


            </div>
            <x-slot:footerFiles>
                <script type="text/javascript">
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    const dosuji1Select = document.getElementById('dosuji1');
                    const dosuji2Select = document.getElementById('dosuji2');

                    const updateOptions = (select1, select2) => {
                        const selectedValue = select1.value;
                        Array.from(select2.options).forEach(option => {
                            option.disabled = option.value === selectedValue;
                            option.style.backgroundColor = option.disabled ? 'darkgray' : '';
                            option.style.color = option.disabled ? 'white' : '';
                        });
                    };

                    dosuji1Select.addEventListener('change', () => updateOptions(dosuji1Select, dosuji2Select));
                    dosuji2Select.addEventListener('change', () => updateOptions(dosuji2Select, dosuji1Select));

                    // Initial setup
                    updateOptions(dosuji1Select, dosuji2Select);
                    updateOptions(dosuji2Select, dosuji1Select);

                    ClassicEditor
                        .create(document.querySelector('#alasan'))
                        .then(editor => {
                            console.log(editor);
                        })
                        .catch(error => {
                            console.error(error);
                        });

                    $(document).on('click', '.tolak', function() {
                        var id = $(this).attr("id");
                        $('#alasan_id').val(id);
                        $('#alasan_modal').modal('show');
                    });

                    $('#form_alasan').on('submit', function(event) {
                        event.preventDefault();
                        var form_data = $(this).serialize();
                        $.ajax({
                            url: "{{ route('admin.show.tolak.judul') }}",
                            method: "POST",
                            data: form_data,
                            dataType: "json",
                            beforeSend: function() {
                                $("#action_alasan").html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu</span>');
                                $("#action_alasan").prop('disabled', true);
                                setTimeout(function() {
                                    $("#action_alasan").html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" /><polyline points="17 21 17 13 7 13 7 21" /><polyline points="7 3 7 8 15 8" /></svg>Simpan');
                                    $("#action_alasan").prop('disabled', false);
                                }, 3000);
                            },
                            success: function(data) {
                                if (data.error.length > 0) {
                                    var error_html = '';
                                    for (var count = 0; count < data.error.length; count++) {
                                        error_html += '<div class="alert alert-danger">' + data.error[count] + '</div>';
                                    }
                                    $('#form_out').html(error_html);
                                } else {
                                    Swal.fire({
                                        title: 'Berhasil',
                                        text: "Status pendaftaran berhasil diperbarui",
                                        icon: "success",
                                        showConfirmButton: false,
                                        timer: 2500
                                    })
                                    $('#alasan_modal').modal('hide');
                                    setTimeout(function() {
                                        window.location.href = "{{ route('admin.index.judul') }}";
                                    }, 2500);
                                }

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
                    });

                    $(document).on('click', '.terima', function() {
                        var id = $(this).attr("id");
                        $('#penguji_id').val(id);
                        $('#diterima').modal('show');
                        $('#action_uji').val('Kirim');
                    })

                    $('#form_diterima').on('submit', function(event) {
                        event.preventDefault();
                        var form_data = $(this).serialize();
                        Swal.fire({
                            title: 'Apakah anda yakin?',
                            text: 'Status pendaftaran tidak dapat diubah setelah diperbarui',
                            icon: "warning",
                            confirmButtonText: "Ya",
                            cancelButtonText: "Tidak",
                            showCancelButton: true,
                            confirmButtonColor: "#28A745",
                            cancelButtonColor: "#d33",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{ route('admin.show.terima.judul') }}",
                                    method: "POST",
                                    data: form_data,
                                    dataType: "json",
                                    beforeSend: function() {
                                        $("#action_uji").html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu</span>');
                                        $("#action_uji").prop('disabled', true);
                                        setTimeout(function() {
                                            $("#action_uji").html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" /><polyline points="17 21 17 13 7 13 7 21" /><polyline points="7 3 7 8 15 8" /></svg>Simpan');
                                            $("#action_uji").prop('disabled', false);
                                        }, 3000);
                                    },
                                    success: function(data) {
                                        if (data.error.length > 0) {
                                            var error_html = '';
                                            for (var count = 0; count < data.error.length; count++) {
                                                error_html += '<div class="alert alert-danger">' + data.error[count] + '</div>';
                                            }
                                            $('#form_outuji').html(error_html);
                                        } else {
                                            Swal.fire({
                                                title: 'Berhasil',
                                                text: "Status pendaftaran berhasil diperbarui",
                                                icon: "success",
                                                showConfirmButton: false,
                                                timer: 2500
                                            })
                                            $('#diterima').modal('hide');
                                            setTimeout(function() {
                                                window.location.href = "{{ route('admin.index.judul') }}";
                                            }, 2500);

                                        }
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
                        })
                    });
                </script>
                </x-slot>
</x-base-layout>
@elseif (Route::currentRouteName() === 'admin.show.penerimaan.judul')
<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Pendaftaran Judul
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
            <style>
                pre {
                    font-size: 14px;
                    color: #212529;
                    margin: 0;
                    font-family: Nunito, sans-serif;

                }

                .jdl {
                    white-space: pre-wrap;
                    text-indent: -157px;
                    padding-left: 157px;
                }

                .lampiran:hover {
                    text-decoration: underline;
                }

                .ck-editor__editable {
                    min-height: 150px;
                }

                .alasan {
                    display: inline-block;
                    color: red !important;
                }

                p {

                    color: red;
                }
            </style>
            </x-slot>

            <x-widgets.breadcumb :titles="$titles = ['Riwayat Pendaftaran/Detail']" />
            @foreach($daftar as $jdl)
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif

                <div id="diterima" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content" style="background-color: white">
                            <form method="post" id="form_diterima">
                                <div class="modal-header">
                                    <h4 class="modal-title"> Ubah Penguji</h4>
                                </div>
                                <div class="modal-body">
                                    {{csrf_field()}}
                                    <span id="form_berhasil"></span>
                                    <div class=" form-group">
                                        <label for="recipient-name" class="col-form-label">Dosen Penguji 1</label>
                                        <select class="form-select-lg form-select" name="dosuji1" id="dosuji1" required>
                                            @foreach ($dosen as $dsn)
                                            <option @selected($jdl->dosen_penguji_1_id == $dsn->id)
                                                value="{{$dsn->id}}">{{$dsn->nama_dosen}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="recipient-name" class="col-form-label">Dosen Penguji 2</label>
                                        <select class="form-select-lg form-select" name="dosuji2" id="dosuji2" required>
                                            @foreach ($dosen as $dsn)
                                            <option @selected($jdl->dosen_penguji_2_id == $dsn->id)
                                                value="{{$dsn->id}}">{{$dsn->nama_dosen}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" name="penguji_id" id="penguji_id" value="" />
                                    <button type="submit" id="action_uji" class="btn btn-info">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                            <polyline points="17 21 17 13 7 13 7 21" />
                                            <polyline points="7 3 7 8 15 8" />
                                        </svg>
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <div class="col-md-12">
                    <x-widgets.card-primary title="Detail">
                        <x-slot:before>
                        </x-slot:before>

                        <ul class="list-group list-group-light">
                            <li class="list-group-item border-0">
                                <pre>Nama                           : {{Str::title($jdl->mahasiswa->nama_lengkap)}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>NIM                              : {{$jdl->mahasiswa->nim}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre class="jdl">Judul                            : {{$jdl->judul}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Bidang Minat               : {{$jdl->bidang_minat->minat}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 1             : {{$jdl->dosen_pembimbing_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 2             : {{$jdl->dosen_pembimbing_2->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Penguji 1                     : {{$jdl->dosen_penguji_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Penguji 2                     : {{$jdl->dosen_penguji_2->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Tanggal Pendaftaran  : {{$jdl->created_at->translatedFormat('d F Y')}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Tanggal Verifikasi       : {{Carbon\Carbon::parse($jdl->verification_at)->translatedFormat('d F Y')}}</pre>
                            </li>
                            @if ($jdl->lampiran !== null)
                            <li class="list-group-item border-0">
                                Lampiran &emsp;&emsp;&emsp;&emsp;&emsp;&ensp;:
                                @foreach (json_decode($jdl->lampiran) as $index => $file)
                                <a class="lampiran link-primary pb-2" type="button" data-bs-toggle="modal" title="{{$file}}" data-bs-target="#exampleModal{{ $index }}">{!! $file !!}</a> <br> &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;
                                <?php
                                $extension = collect(explode('.', $file))->last();
                                ?>
                                @if (strtolower($extension) === 'pdf')
                                <div class="modal fade" id="exampleModal{{ $index }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent">
                                            <div class="modal-body">
                                                <object class="rounded" data="{{ asset('uploads/Assets/'.$file) }}" width="760" height="550"></object>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                @elseif (strtolower($extension) === 'png')
                                <div class="modal fade" id="exampleModal{{ $index }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" style="width: auto;">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent;  ">
                                            <div class="modal-body text-center">
                                                <img class="img-fluid rounded" src="{{asset('uploads/Assets/'.$file)}}">
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                @elseif (strtolower($extension) === 'jpg' || strtolower($extension) === 'jpeg')
                                <div class="modal fade" id="exampleModal{{ $index }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" style="width: auto;">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent;  ">
                                            <div class="modal-body text-center">
                                                <img class="img-fluid rounded" src="{{asset('uploads/Assets/'.$file)}}">
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </li>
                            @endif
                        </ul>

                    </x-widgets.card-primary>
                    <br>
                    <div class="float-end">
                        <a class="btn btn-info" href="{{ route('admin.index.penerimaan.judul') }}">
                            << Kembali </a>
                                <a class="btn btn-warning terima" id="{{$jdl->id}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                    </svg>
                                    Ubah
                                </a>
                    </div>
                </div>
            </div>
            @endforeach
            <x-slot:footerFiles>
                <script type="text/javascript">
                    //Ubah status
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    document.addEventListener('DOMContentLoaded', () => {
                        const dosuji1 = document.getElementById('dosuji1');
                        const dosuji2 = document.getElementById('dosuji2');

                        const updateOptions = (select1, select2) => {
                            const selectedValue = select1.value;
                            Array.from(select2.options).forEach(option => {
                                option.disabled = option.value === selectedValue;
                                option.style.backgroundColor = option.disabled ? 'darkgray' : '';
                                option.style.color = option.disabled ? 'white' : '';
                            });
                        };

                        dosuji1.addEventListener('change', () => updateOptions(dosuji1, dosuji2));
                        dosuji2.addEventListener('change', () => updateOptions(dosuji2, dosuji1));

                        // Initial setup
                        updateOptions(dosuji1, dosuji2);
                        updateOptions(dosuji2, dosuji1);
                    });

                    $(document).on('click', '.terima', function() {
                        var id = $(this).attr("id");
                        $('#penguji_id').val(id);
                        $('#diterima').modal('show');
                    })

                    $('#form_diterima').on('submit', function(event) {
                        event.preventDefault();
                        var form_data = $(this).serialize();
                        $.ajax({
                            url: "{{ route('admin.show.terima.judul') }}",
                            method: "POST",
                            data: form_data,
                            dataType: "json",
                            beforeSend: function() {
                                $("#action_uji").html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu</span>');
                                $("#action_uji").prop('disabled', true);
                                setTimeout(function() {
                                    $("#action_uji").html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" /><polyline points="17 21 17 13 7 13 7 21" /><polyline points="7 3 7 8 15 8" /></svg>Simpan');
                                    $("#action_uji").prop('disabled', false);
                                }, 3000);
                            },
                            success: function(data) {
                                if (data.error.length > 0) {
                                    var error_html = '';
                                    for (var count = 0; count < data.error.length; count++) {
                                        error_html += '<div class="alert alert-danger">' + data.error[count] + '</div>';
                                    }
                                    $('#form_outuji').html(error_html);
                                } else {
                                    Swal.fire({
                                        title: 'Berhasil',
                                        text: "Dosen Penguji berhasil diubah",
                                        icon: "success",
                                        showConfirmButton: false,
                                        timer: 2500
                                    })
                                    $('#diterima').modal('hide');
                                    setTimeout(function() {
                                        window.location.href = "{{ route('admin.index.penerimaan.judul') }}";
                                    }, 2500);

                                }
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
                    });
                </script>
                </x-slot>
</x-base-layout>
@endif