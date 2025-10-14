<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Detail Mahasiswa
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
            </x-slot>

            <x-widgets.breadcumb :titles="$titles = [ 'Detail Mahasiswa']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif

                <div class="col-md-12">
                    <x-widgets.card-primary title="Detail Data Mahasiswa">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-info" href="{{ route('kaprodi.monitoring') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>
                        @foreach($mahasiswa as $mhs)
                        @php
                        // Filter data seminar_sidang berdasarkan tahapan_ta 'seminar proposal' dan mahasiswa_id yang sesuai
                        $sempro = $mhs->where('mahasiswa_id',$maha)->where('tahapan_ta', 'Seminar Proposal')->first();
                        $semhas = $mhs->where('mahasiswa_id',$maha)->where('tahapan_ta', 'Seminar Hasil')->first();
                        $sidang = $mhs->where('mahasiswa_id',$maha)->where('tahapan_ta', 'Sidang Akhir')->first();

                        $tanggalSempro = $mhs->where('mahasiswa_id',$maha)->where('tahapan_ta', 'Seminar Proposal')->latest('tanggal_pelaksanaan')->value('tanggal_pelaksanaan');
                        $tanggalSidang = $mhs->where('mahasiswa_id',$maha)->where('tahapan_ta', 'Sidang Akhir')->latest('tanggal_pelaksanaan')->value('tanggal_pelaksanaan');
                        if (!$tanggalSidang) {
                        $tanggalSidang = now()->toDateString();
                        }
                        $diff = strtotime($tanggalSidang) - strtotime($tanggalSempro);
                        $tahun = floor($diff / (365 * 24 * 60 * 60)); // 1 tahun = 365 hari
                        $sisaHari = $diff % (365 * 24 * 60 * 60);
                        $bulan = floor($sisaHari / (30 * 24 * 60 * 60)); // 1 bulan = 30 hari
                        $sisaHari %= (30 * 24 * 60 * 60);
                        $hari = floor($sisaHari / (24 * 60 * 60));
                        // Format tampilan
                        $durasiPengerjaan = '';
                        if ($tahun > 0) {
                        $durasiPengerjaan .= "$tahun tahun";
                        }
                        if ($bulan > 0) {
                        $durasiPengerjaan .= " $bulan bulan";
                        }
                        if ($hari > 0) {
                        $durasiPengerjaan .= " $hari hari";
                        }
                        @endphp
                        <ul class="list-group list-group-light">
                            <li class="list-group-item border-0">Nama : {{$mhs->mahasiswa->nama_lengkap}}</li>
                            <li class="list-group-item border-0">NIM : {{$mhs->mahasiswa->nim}}</li>
                            <li class="list-group-item border-0">Status Tugas Akhir : {{$mhs->tahapan_ta}}</li>
                            <li class="list-group-item border-0">Judul : {{$mhs->tugasAkhir->judul}}</li>
                            <li class="list-group-item border-0">Bidang Minat : {{optional($mhs->tugasAkhir->bidang_minat)->minat}}</li>
                            <li class="list-group-item border-0">Pembimbing 1 : {{optional($mhs->tugasAkhir)->dosen_pembimbing_1->nama_dosen}}</li>
                            <li class="list-group-item border-0">Pembimbing 2 : {{optional($mhs->tugasAkhir)->dosen_pembimbing_2->nama_dosen}}</li>
                            <li class="list-group-item border-0">Penguji 1 : {{optional($mhs->tugasAkhir)->dosen_penguji_1->nama_dosen}}</li>
                            <li class="list-group-item border-0">Penguji 2 : {{optional($mhs->tugasAkhir)->dosen_penguji_2->nama_dosen}}</li>

                            @if($sempro)
                            @php
                            $formatTanggal = date("d F Y", strtotime($sempro->tanggal_pelaksanaan));
                            @endphp
                            <li class="list-group-item border-0">Tempat dan Jadwal Sempro : {{$sempro->tempat_pelaksanaan}}/{{$formatTanggal}}/{{$sempro->jam_pelaksanaan}}</li>
                            @else
                            <li class="list-group-item border-0">Tempat dan Jadwal Sempro : Belum Melaksanakan</li>
                            @endif
                            @if($semhas)
                            @php
                            $formatTanggal = date("d F Y", strtotime($semhas->tanggal_pelaksanaan));
                            @endphp
                            <li class="list-group-item border-0">Tempat dan Jadwal Semhas : {{$semhas->tempat_pelaksanaan}}/{{$formatTanggal}}/{{$semhas->jam_pelaksanaan}}</li>
                            @else
                            <li class="list-group-item border-0">Tempat dan Jadwal Semhas : Belum Melaksanakan</li>
                            @endif
                            @if($sidang)
                            @php
                            $formatTanggal = date("d F Y", strtotime($sidang->tanggal_pelaksanaan));
                            @endphp
                            <li class="list-group-item border-0">Tempat dan Jadwal Sidang Akhir : {{$sidang->tempat_pelaksanaan}}/{{$formatTanggal}}/{{$sidang->jam_pelaksanaan}}</li>
                            @else
                            <li class="list-group-item border-0">Tempat dan Jadwal Sidang Akhir : Belum Melaksanakan</li>
                            @endif
                            <li class="list-group-item border-0">Durasi Pengerjaan: {{ $durasiPengerjaan ?: 'Belum selesai' }}</li>

                        </ul>
                        @endforeach
                    </x-widgets.card-primary>
                    <br>
                </div>


            </div>
            <x-slot:footerFiles>
                </x-slot>
</x-base-layout>