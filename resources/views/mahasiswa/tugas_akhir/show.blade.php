<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Tugas Akhir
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



            @vite(['resources/rtl/scss/light/assets/elements/custom-pagination.scss', 'resources/rtl/scss/dark/assets/elements/custom-pagination.scss'])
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
            </style>
            </x-slot>

            <x-widgets.breadcumb :titles="$titles = ['Detail Pendaftaran']" />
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
                                <a class="btn btn-dark" href="{{ route('mahasiswa.index.tugas.akhir') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>

                        @foreach($daftar as $dft)
                        <ul class="list-group list-group-light">
                            <li class="list-group-item border-0">
                                <pre>Judul                            : {{$dft->judul}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Bidang Minat               : {{$dft->bidang_minat->minat}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 1             : {{$dft->dosen_pembimbing_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Pembimbing 2             : {{$dft->dosen_pembimbing_2->nama_dosen}}</pre>
                            </li>
                            @if ($dft-> dosen_penguji_1_id !== null)
                            <li class="list-group-item border-0">
                                <pre>Penguji 1                     : {{$dft->dosen_penguji_1->nama_dosen}}</pre>
                            </li>
                            <li class="list-group-item border-0">
                                <pre>Penguji 2                     : {{$dft->dosen_penguji_2->nama_dosen}}</pre>
                            </li>
                            @endif
                            <li class="list-group-item border-0">
                                <pre>Tanggal Pendaftaran  : {{$dft->created_at->translatedFormat('d F Y')}}</pre>
                            </li>

                            @if ($dft-> verification_at !== null)
                            <li class="list-group-item border-0">
                                <pre>Tanggal Verifikasi       : {{Carbon\Carbon::parse($dft->verification_at)->translatedFormat('d F Y')}}</pre>
                            </li>
                            @endif
                            @if ($dft-> lampiran !== null)
                            <li class="list-group-item border-0">
                                Lampiran &emsp;&emsp;&emsp;&emsp;&emsp;&ensp;:
                                @foreach (json_decode($dft->lampiran) as $index => $file)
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