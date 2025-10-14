<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Detail Sempro
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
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
            @vite(['resources/rtl/scss/light/assets/elements/custom-pagination.scss', 'resources/rtl/scss/dark/assets/elements/custom-pagination.scss'])
            </x-slot>
            <style>
                pre {
                    font-size: 14px;
                    color: #212529;
                    margin: 0;
                    font-family: Nunito, sans-serif;
                }

                .lampiran:hover {
                    text-decoration: underline;
                }

                .proposal:hover {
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
                                <a class="btn btn-dark" href="{{ route('mahasiswa.index.sempro') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>
                        @foreach($sempro as $smp)
                        <ul class="list-group list-group-light">

                            <li class="list-group-item border-0">
                                <pre>Judul                            : {{$smp->tugasAkhir->judul}}</pre>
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
                            @if ($smp-> tempat_pelaksanaan !== null)
                            <li class="list-group-item border-0">
                                <pre>Detail Pelaksanaan     : {{$smp->tempat_pelaksanaan}} / {{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedFormat('d F Y')}} / {{$smp->jam_pelaksanaan}}</pre>
                            </li>
                            @endif
                            <li class="list-group-item border-0">
                                <pre>Tanggal Pendaftaran  : {{$smp->created_at->translatedFormat('d F Y')}}</pre>
                            </li>
                            @if ($smp-> verification_at !== null)
                            <li class="list-group-item border-0">
                                <pre>Tanggal Verifikasi       : {{Carbon\Carbon::parse($smp->verification_at)->translatedFormat('d F Y')}}</pre>
                            </li>
                            @endif
                            <li class="list-group-item border-0">
                                <div class="modal fade" id="sempro" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="background-color: transparent; border-color:transparent">
                                            <div class="modal-body">
                                                <object class="rounded" data="{{ asset('uploads/Assets/'.$smp->file_dokumen_ta) }}" width="760" height="550"></object>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <pre>File Proposal              : <a class="proposal link-primary pb-2" type="button" data-bs-toggle="modal" title="{{$smp->file_dokumen_ta}}" data-bs-target="#sempro">{!! $smp->file_dokumen_ta !!}</a></pre>
                            </li>
                            @if ($smp-> file_lampiran !== null)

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


                </div>


            </div>
            <x-slot:footerFiles>
                <script type="text/javascript">
                </script>
                </x-slot>
</x-base-layout>