@if (Route::currentRouteName() === 'admin.show.semhas')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Seminar Hasil
        </x-slot>
        <x-slot:headerFiles>
            <!-- <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
            <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
            <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
            @vite(['resources/assets/js/widgets/modules-widgets.js'])
            <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
            @vite(['resources/assets/js/custom.js'])
            <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
            @vite(['resources/assets/js/apps/invoice-list.js'])
            <script type="module" src="{{asset('plugins/table/datatable/datatables.js')}}"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>


            @vite(['resources/rtl/scss/light/assets/elements/custom-pagination.scss', 'resources/rtl/scss/dark/assets/elements/custom-pagination.scss']) -->
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
            </x-slot>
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

            <x-widgets.breadcumb :titles="$titles = ['Seminar Hasil']" />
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
                                    <h4 class="modal-title">Alasan Penolakan<span style="color: red;">*</span></h4>
                                </div>
                                <div class="modal-body">
                                    {{csrf_field()}}
                                    <span id="form_out"></span>
                                    <div class="form-group">
                                        @foreach($sempro as $smp)
                                        <textarea class="form-control" placeholder="Masukkan alasan" name="alasan" id="alasan">{{$smp->alasan_penolakan}}</textarea>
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
                                    <h4 class="modal-title">Detail Seminar</h4>
                                </div>
                                <div class="modal-body">
                                    {{csrf_field()}}
                                    <span id="form_berhasil"></span>
                                    <div class="form-group">
                                        <label for="recipient-name" class="col-form-label ">Tanggal Pelaksanaan<span style="color: red;">*</span></label>
                                        <input type="date" class="form-control text-capitalize" name="tanggal" id="tanggal" value="{{$smp->tanggal_pelaksanaan}}" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="recipient-name" class="col-form-label">Tempat Pelaksanaan<span style="color: red;">*</span></label>
                                        <input type="text" class="form-control " name="tempat" id="tempat" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="recipient-name" class="col-form-label">Waktu Pelaksanaan<span style="color: red;">*</span></label>
                                        <input type="time" class="form-control" name="waktu" id="waktu" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" name="diterima_id" id="diterima_id" value="" />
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
                                <a class="btn btn-dark" href="{{ route('admin.index.semhas') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>

                        <ul class="list-group list-group-light">
                            <li class="list-group-item border-0">
                                <pre>Nama                           : {{Str::title($smp->mahasiswa->nama_lengkap)}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>NIM                              : {{$smp->mahasiswa->nim}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre class="jdl">Judul                            : {{$smp->tugasAkhir->judul}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Bidang Minat               : {{$smp->tugasAkhir->bidang_minat->minat}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 1             : {{$smp->tugasAkhir->dosen_pembimbing_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 2             : {{$smp->tugasAkhir->dosen_pembimbing_2->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Penguji 1                     : {{$smp->tugasAkhir->dosen_penguji_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Penguji 2                     : {{$smp->tugasAkhir->dosen_penguji_2->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Tanggal Pendaftaran  : {{$smp->created_at->translatedformat('d F Y')}}</pre>
                            </li>
                            @if ($smp->tanggal_pelaksanaan !== null)
                            <li class="list-group-item border-0">
                                <pre>Tanggal Seminar        : {{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedformat('d F Y')}}</pre>
                            </li>
                            @endif
                            @if ($smp->alasan_penolakan !== null)
                            <li class="list-group-item border-0">
                                <pre>Alasan Penolakan       : <div class="alasan">{!!$smp->alasan_penolakan!!}</div></pre>
                            </li>
                            @endif
                            <li class="list-group-item border-0">
                                <pre>File Proposal              : <a class="lampiran link-primary" type="button" data-bs-toggle="modal"  data-bs-target="#proposal">{{$smp->file_dokumen_ta}}</a></pre>
                                <div class="modal fade" id="proposal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent">
                                            <div class="modal-body">
                                                <embed class="rounded" src="{{ asset('uploads/Proposal/'.$smp->file_dokumen_ta) }}" width="760" height="550"></embed>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            @if ($smp->file_lampiran !== null)
                            <li class="list-group-item border-0">
                                Lampiran &emsp;&emsp;&emsp;&emsp;&emsp;&ensp;:
                                @foreach (json_decode($smp->file_lampiran) as $index => $file)
                                <a class="lampiran link-primary pb-2" type="button" data-bs-toggle="modal" title="{{$file}}" data-bs-target="#exampleModal{{ $index }}">{!! $file !!}</a> <br> &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;
                                <?php
                                $extension = collect(explode('.', $file))->last();
                                ?>
                                @if (strtolower($extension) === 'pdf')
                                <div class="modal fade" id="exampleModal{{ $index }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent">
                                            <div class="modal-body">
                                                <embed class="rounded" src="{{ asset('uploads/Assets/'.$file) }}" width="760" height="550"></embed>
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

                    @if ($smp->alasan_penolakan !== null)
                    <div class="float-end">
                        <a class="btn btn-success terima" id="{{$smp->id}}">
                            <svg viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M4 12.6111L8.92308 17.5L20 6.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </svg>
                            Terima
                        </a>
                        <a class="btn btn-danger tolak" id="{{$smp->id}}">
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
                        <a class="btn btn-success terima" id="{{$smp->id}}">
                            <svg viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M4 12.6111L8.92308 17.5L20 6.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </svg>
                            Terima
                        </a>
                        <a class="btn btn-danger tolak" id="{{$smp->id}}">
                            <svg fill="#ffffff" viewBox="0 0 180.00 260.00" data-name="Layer 1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" transform="rotate(0)" stroke="#ffffff" stroke-width="0.002">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="1.2"></g>
                                <g id="SVGRepo_iconCarrier">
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
                    //Ubah status
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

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
                                    url: "{{ route('admin.terima.seminar.sidang') }}",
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
                                                window.location.href = "{{ route('admin.index.semhas') }}";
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
                        });
                    });

                    $(document).on('click', '.terima', function() {
                        var id = $(this).attr("id");
                        $('#diterima_id').val(id);
                        $('#diterima').modal('show');
                    })

                    $('#form_alasan').on('submit', function(event) {
                        event.preventDefault();
                        var form_data = $(this).serialize();
                        $.ajax({
                            url: "{{ route('admin.tolak.seminar.sidang') }}",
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
                                        window.location.href = "{{ route('admin.index.semhas') }}";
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
@elseif (Route::currentRouteName() === 'admin.show.penerimaan.semhas')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Seminar Proposal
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
            </x-slot>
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
            </style>
            <x-widgets.breadcumb :titles="$titles = ['Seminar Hasil']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif

                <div class="col-md-12">
                    <x-widgets.card-primary title="Detail">
                        @foreach($sempro as $smp)
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark" href="{{ route('admin.index.penerimaan.semhas') }}">
                                    << Kembali </a>
                                        @if ($smp->total_nilai_akhir !== null)
                                        <a class="btn btn-outline-success" id="berita-acara" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                <polyline points="7 10 12 15 17 10" />
                                                <line x1="12" x2="12" y1="15" y2="3" />
                                            </svg>
                                            Berita Acara
                                        </a>
                                        @endif
                            </div>
                        </x-slot:before>

                        <div id="diterima" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content" style="background-color: white">
                                    <form method="post" id="form_diterima">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Detail Seminar</h4>
                                        </div>
                                        <div class="modal-body">
                                            {{csrf_field()}}
                                            <span id="form_berhasil"></span>
                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label ">Tanggal Pelaksanaan<span style="color: red;">*</span></label>
                                                <input type="date" class="form-control text-capitalize" name="tanggal" id="tanggal" value="{{$smp->tanggal_pelaksanaan}}" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Tempat Pelaksanaan<span style="color: red;">*</span></label>
                                                <input type="text" class="form-control " name="tempat" id="tempat" value="{{$smp->tempat_pelaksanaan}}" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Waktu Pelaksanaan<span style="color: red;">*</span></label>
                                                <input type="time" class="form-control" name="waktu" id="waktu" value="{{$smp->jam_pelaksanaan}}" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" name="diterima_id" id="diterima_id" value="" />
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



                        <ul class="list-group list-group-light">
                            <li class="list-group-item border-0">
                                <pre>Nama                           : {{Str::title($smp->mahasiswa->nama_lengkap)}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>NIM                              : {{$smp->mahasiswa->nim}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre class="jdl">Judul                            : {{$smp->tugasAkhir->judul}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Bidang Minat               : {{$smp->tugasAkhir->bidang_minat->minat}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 1             : {{$smp->tugasAkhir->dosen_pembimbing_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 2             : {{$smp->tugasAkhir->dosen_pembimbing_2->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Penguji 1                     : {{$smp->tugasAkhir->dosen_penguji_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Penguji 2                     : {{$smp->tugasAkhir->dosen_penguji_2->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Tanggal Pendaftaran  : {{$smp->created_at->translatedformat('d F Y')}}</pre>
                            </li>

                            <li class="list-group-item border-0">
                                <pre>Detail Pelaksanaan     : {{$smp->tempat_pelaksanaan}} / {{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->format('d F Y')}} / {{Carbon\Carbon::parse($smp->jam_pelaksanaan)->format('h:i')}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Tanggal Terverifikasi  : {{Carbon\Carbon::parse($smp->verification_at)->translatedformat('d F Y')}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>File Proposal              : <a class="lampiran link-primary" type="button" data-bs-toggle="modal"  data-bs-target="#proposal">{{$smp->file_dokumen_ta}}</a></pre>
                                <div class="modal fade" id="proposal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent">
                                            <div class="modal-body">
                                                <embed class="rounded" src="{{ asset('uploads/Proposal/'.$smp->file_dokumen_ta) }}" width="760" height="550"></embed>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            @if ($smp->file_lampiran !== null)
                            <li class="list-group-item border-0">
                                Lampiran &emsp;&emsp;&emsp;&emsp;&emsp;&ensp;:
                                @foreach (json_decode($smp->file_lampiran) as $index => $file)
                                <a class="lampiran link-primary pb-2" type="button" data-bs-toggle="modal" title="{{$file}}" data-bs-target="#exampleModal{{ $index }}">{!! $file !!}</a> <br> &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;
                                <?php
                                $extension = collect(explode('.', $file))->last();
                                ?>
                                @if (strtolower($extension) === 'pdf')
                                <div class="modal fade" id="exampleModal{{ $index }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent">
                                            <div class="modal-body">
                                                <embed class="rounded" src="{{ asset('uploads/Assets/'.$file) }}" width="760" height="550"></embed>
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
                        <div class="float-end">

                            <a class="btn btn-warning terima" id="{{$smp->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                </svg>
                                Ubah
                            </a>
                        </div>
                        @endforeach
                    </x-widgets.card-primary>

                </div>


            </div>
            <x-slot:footerFiles>
                <script type="text/javascript">
                    //Ubah status
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                    });

                    document.getElementById('berita-acara').addEventListener('click', function() {
                        window.open("{{ route('admin.berita.acara.semhas',$smp->id) }}", '_blank');
                    });

                    $(document).on('click', '.terima', function() {
                        var id = $(this).attr("id");
                        $('#diterima_id').val(id);
                        $('#diterima').modal('show');

                    })

                    $('#form_diterima').on('submit', function(event) {
                        event.preventDefault();
                        var form_data = $(this).serialize();
                        $.ajax({
                            url: "{{ route('admin.terima.seminar.sidang') }}",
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
                                        window.location.href = "{{ route('admin.index.penerimaan.semhas') }}";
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