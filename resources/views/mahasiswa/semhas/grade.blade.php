<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Nilai Sidang Akhir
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

            <x-widgets.breadcumb :titles="$titles = ['Seminar Hasil']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif

                @foreach ($sempro as $smp)
                <div class="col-md-12">
                    <x-widgets.card-primary title="Hasil">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark" href="{{ route('mahasiswa.index.semhas') }}">
                                    << Kembali</a>
                            </div>

                        </x-slot:before>
                        <div>
                            <table class="table  table-hover">
                                <thead>
                                    <tr>
                                        <th style="text-align:center; width:50%">Nilai</th>
                                        <th style="text-align:center; width:50%">Keterangan</th>
                                    </tr>
                                </thead>
                                @if (isset($smp->total_nilai_pembimbing_1) && isset($smp->total_nilai_pembimbing_2) && isset($smp->total_nilai_penguji_1) && isset($smp->total_nilai_penguji_2))
                                <tbody>
                                    <tr>
                                        <td style="text-align:center;">
                                            <div class="mx-auto">
                                                {{$smp->total_nilai_akhir}}
                                            </div>
                                        </td>

                                        <td style="text-align:center;">
                                            <div class="p-2 bg-{{ $hasil < $standar ? 'danger' : 'success' }} bg-gradient text-white rounded mx-auto" style="width: 85px;">
                                                {{ $smp->total_nilai_akhir < $standar ? 'Tidak Lulus' : 'Lulus' }}
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                @else
                                <tbody>
                                    <tr>
                                        <td colspan="2" style="text-align:center;">
                                            Data belum tersedia, silahkan menunggu
                                        </td>
                                    </tr>
                                </tbody>
                                @endif

                            </table>
                        </div>
                    </x-widgets.card-primary>
                    <br>
                    @if (!is_null($smp->catatan_ta_pembimbing_1) || !is_null($smp->catatan_ta_pembimbing_2))
                    <x-widgets.card-primary title="Catatan Evaluasi Dosen Pembimbing">
                        <div>
                            <table class="table  table-hover">
                                <thead>
                                    <tr>
                                        <th style="text-align:center; width:30%">Nama Pembimbing</th>
                                        <th style="text-align:center; width:70%">Catatan Evaluasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!is_null($smp->catatan_ta_pembimbing_1))
                                    <tr>
                                        <td>
                                            <div class="mx-auto">
                                                {!!$smp->tugasAkhir->dosen_pembimbing_1->nama_dosen!!}
                                            </div>
                                        </td>
                                        <td>
                                            <div style="white-space:normal; width:100%" class="mx-auto">
                                                {!!$smp->catatan_ta_pembimbing_1!!}
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                    @if (!is_null($smp->catatan_ta_pembimbing_2))
                                    <tr>
                                        <td>
                                            <div class="mx-auto">
                                                {!!$smp->tugasAkhir->dosen_pembimbing_2->nama_dosen!!}
                                            </div>
                                        </td>
                                        <td>
                                            <div style="white-space:normal; width:100%" class="mx-auto">
                                                {!!$smp->catatan_ta_pembimbing_2!!}
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </x-widgets.card-primary>
                    @endif
                    @if (!is_null($smp->catatan_ta_penguji_1) || !is_null($smp->catatan_ta_penguji_2))
                    <br>
                    <x-widgets.card-primary title="Catatan Evaluasi Dosen Penguji">
                        <div>
                            <table class="table  table-hover">
                                <thead>
                                    <tr>
                                        <th style="text-align:center; width:30%">Nama Penguji</th>
                                        <th style="text-align:center; width:70%">Catatan Evaluasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!is_null($smp->catatan_ta_penguji_1))
                                    <tr>
                                        <td>
                                            <div class="mx-auto">
                                                {!!$smp->tugasAkhir->dosen_penguji_1->nama_dosen!!}
                                            </div>
                                        </td>
                                        <td>
                                            <div style="white-space:normal; width:100%" class="mx-auto">
                                                {!!$smp->catatan_ta_penguji_1!!}
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                    @if (!is_null($smp->catatan_ta_penguji_2))
                                    <tr>
                                        <td>
                                            <div class="mx-auto">
                                                {!!$smp->tugasAkhir->dosen_penguji_2->nama_dosen!!}
                                            </div>
                                        </td>
                                        <td>
                                            <div style="white-space:normal; width:100%" class="mx-auto">
                                                {!!$smp->catatan_ta_penguji_2!!}
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </x-widgets.card-primary>
                    @endif
                    <div class="float-end pt-4">

                    </div>
                </div>
                @endforeach

            </div>
            <x-slot:footerFiles>
                <script type="text/javascript">
                </script>
                </x-slot>
</x-base-layout>