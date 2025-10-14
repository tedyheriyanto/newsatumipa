@if (Route::currentRouteName() === 'dosen.show.sempro')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Detail Sempro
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

            <x-widgets.breadcumb :titles="$titles = [ 'Pendaftaran Seminar Proposal']" />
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
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark" href="{{ route('dosen.index.sempro') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>
                        @foreach($sempro as $smp)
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
                                <pre>Tanggal Seminar        : {{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedformat('d F Y')}}</pre>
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
                        @endforeach
                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script type="text/javascript">
                </script>
                </x-slot>
</x-base-layout>
@elseif (Route::currentRouteName() === 'dosen.show.riwayat.sempro')
<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Detail Sempro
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

            <x-widgets.breadcumb :titles="$titles = [ 'Pendaftaran Seminar Proposal']" />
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
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark" href="{{ route('dosen.index.riwayat.sempro') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>
                        @foreach($sempro as $smp)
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
                                <pre>Tanggal Seminar        : {{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedformat('d F Y')}}</pre>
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
                        @endforeach
                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script type="text/javascript">
                </script>
                </x-slot>
</x-base-layout>
@endif