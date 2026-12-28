<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara</title>

    <style>
        hr.solid {
            border-top: 1px solid #bbb;

        }

        body {
            font-family: "Times New Roman", Times, serif;
        }

        pre {
            font-size: 12;
            color: black;
            margin: 0;
            font-family: "Times New Roman", Times, serif;
        }

        #paramet p {
            margin: 0px;
            padding: 0px;
        }
    </style>
</head>

<body>
    @foreach($sempro as $smp)
    <div style="page-break-after: always;">
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px"></td>
                    <td style="text-align:center; ">
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('image\logo-untan.png'))) }}" height="100px">
                    </td>
                    <td style="text-align:center; width: 555px;">
                        <span><b>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN,</b></span>
                        <br>
                        <span><b>RISET DAN TEKNOLOGI</b></span>
                        <br>
                        <span><b>UNIVERSITAS TANJUNGPURA</b></span>
                        <br>
                        <span><b>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</b></span>
                        <br>
                        @if ( Auth::user()->prodi_id === 1)
                        <span><b>PROGRAM STUDI SISTEM INFORMASI</b></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span><b>PROGRAM STUDI SISTEM KOMPUTER</b></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span><b>PROGRAM STUDI BIOLOGI</b></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span><b>PROGRAM STUDI FISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span><b>PROGRAM STUDI GEOFISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span><b>PROGRAM STUDI MATEMATIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span><b>PROGRAM STUDI STATISTIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span><b>PROGRAM STUDI ILMU KELAUTAN</b></span>
                        @endif

                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="text-align:center">
                        @if ( Auth::user()->prodi_id === 1)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak Telepon/Fax (0561) 743949, e-mail : <span style="color: blue;"><u>sisfo@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>info@siskom.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>biology@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>maths1@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>labstatistika@fmipa.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>marinescience@untan.ac.id</u></span></span>
                        @endif

                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2">
                        <hr class="solid">
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2" style="text-align:center">
                        <span><b>BERITA ACARA</b></span>
                        <br>
                        <span><b>SEMINAR HASIL TUGAS AKHIR</b></span>

                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2" style="width: 555px;">
                        <br>
                        Berdasarkan hasil Seminar Hasil Tugas Akhir yang telah dilaksanakan oleh :
                    </td>
                    <td></td>
                </tr>

            </tbody>

        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">

                    </td>
                    <td style="width: 30px;height: 30px;">
                        <pre>Nama   :</pre>

                    </td>
                    <td colspan="2" style="width: 600px;">
                        <pre>{{Str::title($smp->mahasiswa->nama_lengkap)}}</pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px;">
                    </td>
                    <td style="width: 30px;  height: 30px;">
                        <pre>NIM     :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre>{{$smp->mahasiswa->nim}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;height: 30px;">
                        <pre>Judul    :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{$smp->tugasAkhir->judul}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td></td>
                    <td colspan="3" style="width: 600px;">
                        yang dilaksanakan pada hari {{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedFormat('l')}},
                        Tanggal <b>{{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedFormat('d F Y')}}</b>,
                        pada pukul <b>{{Carbon\Carbon::parse($smp->jam_pelaksanaan)->format('h:i')}} s.d. {{Carbon\Carbon::parse($smp->jam_pelaksanaan)->addHours(2)->format('h:i')}}</b>
                        WIB secara tatap muka di {{$smp->tempat_pelaksanaan}}
                        FMIPA Universitas Tanjungpura.
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td>
                    </td>
                    <td colspan="3">
                        <pre>Nilai Seminar Hasil Penelitian Skripsi adalah bernilai : {{$smp->total_nilai_akhir}}</pre>
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td>
                    </td>
                    <td colspan="3">
                        <pre>Dinyatakan bahwa, Tugas Akhir tersebut di atas <b>{{ $smp->total_nilai_akhir < $standar ? 'DITOLAK' : 'DITERIMA' }}</b><sup>*)</sup></pre>
                    </td>
                    <td></td>

                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="3">
                        <span>dengan catatan : Sesuai notulen seminar hasil</span>
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="3" style="text-align:right">
                        <p style="padding-right:70px;">Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</p>
                    </td>

                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
        <table border="1">
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <p>Dosen Pembimbing I,</p>
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <p>Dosen Pembimbing II,</p>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; height:30px;">
                    </td>
                    <td colspan="2" style="width: 350px; height:30px;">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_1->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_pembimbing_1->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_pembimbing_1->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_pembimbing_1->nip_nidk}}</span>
                        @endif
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_2->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_pembimbing_2->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_pembimbing_2->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_pembimbing_2->nip_nidk}}</span>
                        @endif
                    </td>
                    <td style="width: 10px"></td>
                </tr>

                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <p>Dosen Penguji I,</p>
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <p>Dosen Penguji II,</p>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; height:30px;">

                    </td>
                    <td colspan="2" style="width: 350px; height:30px;">

                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_penguji_1->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_penguji_1->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_penguji_1->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_penguji_1->nip_nidk}}</span>
                        @endif
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_penguji_2->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_penguji_2->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_penguji_2->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_penguji_2->nip_nidk}}</span>
                        @endif
                    </td>
                    <td style="width: 10px">
                    </td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="4" style="width: 700px; height:20px;">
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td>
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        <span>Mengetahui</span>
                        <br>
                        @if ( Auth::user()->prodi_id === 1)
                        <span>Ketua Jurusan/Program Studi Sistem Informasi</span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span>Ketua Jurusan/Program Studi Sistem Komputer</span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span>Ketua Program Studi Kimia</span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span>Ketua Program Studi Kimia</span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span>Ketua Jurusan/Program Studi Biologi</span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span>Ketua Program Studi Fisika</span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span>Ketua Program Studi GeoFisika</span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span>Ketua Program Studi Matematika</span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span>Ketua Program Studi Statistika</span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span>Ketua Jurusan/Program Studi Ilmu Kelautan</span>
                        @endif
                    </td>
                    <td></td>
                    <td style="width: 10px">
                    </td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="4" style="width: 700px; height:45px;">
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td>
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center">
                        @foreach($dosen as $dsn)
                        <span><u>{{(rtrim($dsn->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($dsn->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$dsn->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$dsn->nip_nidk}}</span>
                        @endif
                        @endforeach
                    </td>
                    <td></td>
                    <td style="width: 10px">
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <div style="page-break-after: always;">
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px"></td>
                    <td style="text-align:center; ">
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('/image/logo-untan.png'))) }}" height="100px">
                    </td>
                    <td style="text-align:center; width: 555px;">
                        <span><b>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN,</b></span>
                        <br>
                        <span><b>RISET DAN TEKNOLOGI</b></span>
                        <br>
                        <span><b>UNIVERSITAS TANJUNGPURA</b></span>
                        <br>
                        <span><b>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</b></span>
                        <br>
                        <span><b>PROGRAM STUDI SISTEM INFORMASI</b></span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="text-align:center">
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak Telepon/Fax (0561) 743949, e-mail : <span style="color: blue;"><u>sisfo@untan.ac.id</u></span></span>
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2">
                        <hr class="solid">
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2" style="text-align:center">
                        <span><b>FORM REKAPITULASI NILAI</b></span>
                        <br>
                        <span><b>SEMINAR HASIL TUGAS AKHIR</b></span>

                    </td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="3" style="width: 630px; height:30px">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">

                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;">Nama   :</pre>
                    </td>
                    <td colspan="2" style="width: 600px;">
                        <pre style="padding-bottom: 10px;">{{Str::title($smp->mahasiswa->nama_lengkap)}}</pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;">NIM     :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="padding-bottom: 10px;">{{$smp->mahasiswa->nim}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 20px;">Judul    :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%; padding-bottom: 20px;">
                        {{$smp->tugasAkhir->judul}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
            </tbody>
        </table>
        <table style="border: 1px solid black;border-collapse: collapse; padding-left: 18px;">
            <tr>
                <th style="text-align: center; width: 380px; border: 1px solid black;border-collapse: collapse;"><b>Penilai</b></th>
                <th style="text-align: center; width: 120px; border: 1px solid black;border-collapse: collapse;"><b>Nilai</b></th>
                <th style="text-align: center; width: 157px; border: 1px solid black;border-collapse: collapse;"><b>Nilai Seminar Hasil</b></th>
            </tr>
            <tr>
                <td style="white-space:normal; width:100%; width: 380px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_1->nama_dosen,"."))}}</p>
                </td>
                <td style="text-align: center; width: 120px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_pembimbing_1}}</p>
                </td>
                <td rowspan="4" style="text-align: center; width: 157px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_akhir}}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 380px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_2->nama_dosen,"."))}}</p>
                </td>
                <td style="text-align: center; width: 120px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_pembimbing_2}}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 380px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{(rtrim($smp->tugasAkhir->dosen_penguji_1->nama_dosen,"."))}}</p>
                </td>
                <td style="text-align: center; width: 120px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_penguji_1}}</p>
                </td>
            </tr>
            <tr>
                <td style="width: 380px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{(rtrim($smp->tugasAkhir->dosen_penguji_2->nama_dosen,"."))}}</p>
                </td>
                <td style="text-align: center; width: 120px; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_penguji_2}}</p>
                </td>
            </tr>

        </table>
        <table border="1">
            <tr>
                <td style="width: 10px"></td>
                <td style="width: 330px"></td>
                <td style="width: 330px; text-align:center">
                    <p>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</p>
                </td>
                <td style="width: 10px"></td>
            </tr>
            <tr>
                <td style="width: 10px"></td>
                <td style="width: 330px; text-align:center">
                    <span>Mengetahui,</span>
                    <br>
                    @if ( Auth::user()->prodi_id === 1)
                    <span>Ketua Jurusan/Program Studi Sistem Informasi</span>
                    @elseif ( Auth::user()->prodi_id === 2)
                    <span>Ketua Jurusan/Program Studi Sistem Komputer</span>
                    @elseif ( Auth::user()->prodi_id === 3)
                    <span>Ketua Program Studi Kimia</span>
                    @elseif ( Auth::user()->prodi_id === 4)
                    <span>Ketua Program Studi Kimia</span>
                    @elseif ( Auth::user()->prodi_id === 5)
                    <span>Ketua Jurusan/Program Studi Biologi</span>
                    @elseif ( Auth::user()->prodi_id === 6)
                    <span>Ketua Program Studi Fisika</span>
                    @elseif ( Auth::user()->prodi_id === 7)
                    <span>Ketua Program Studi GeoFisika</span>
                    @elseif ( Auth::user()->prodi_id === 8)
                    <span>Ketua Program Studi Matematika</span>
                    @elseif ( Auth::user()->prodi_id === 9)
                    <span>Ketua Program Studi Statistika</span>
                    @elseif ( Auth::user()->prodi_id === 10)
                    <span>Ketua Jurusan/Program Studi Ilmu Kelautan</span>
                    @endif
                </td>
                <td style="width: 330px; text-align:center">
                    <span>Ketua Tim Penguji,</span>
                </td>
                <td style="width: 10px"></td>
            </tr>
            <tr>
                <td style="width: 10px; height:50px"></td>
                <td style="width: 330px; height:50px">
                </td>
                <td style="width: 330px; height:50px">
                </td>
                <td style="width: 10px; height:50px"></td>
            </tr>
            <tr>
                <td style="width: 10px;"></td>
                <td style="width: 330px; text-align:center">
                    @foreach($dosen as $dsn)
                    <span><u>{{(rtrim($dsn->nama_dosen,"."))}}</u></span>
                    <br>
                    @if (substr($dsn->nip_nidk, 0, 2) === '88')
                    <span>NIDK. {{$dsn->nip_nidk}}</span>
                    @else
                    <span>NIP. {{$dsn->nip_nidk}}</span>
                    @endif
                    @endforeach
                </td>
                <td style="width: 330px; text-align:center">
                    <span><u>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_1->nama_dosen,"."))}}</u></span>
                    <br>
                    @if (substr($smp->tugasAkhir->dosen_pembimbing_1->nip_nidk, 0, 2) === '88')
                    <span>NIDK. {{$smp->tugasAkhir->dosen_pembimbing_1->nip_nidk}}</span>
                    @else
                    <span>NIP. {{$smp->tugasAkhir->dosen_pembimbing_1->nip_nidk}}</span>
                    @endif
                </td>
                <td style="width: 10px;"></td>
            </tr>
            <tr>
                <td style="width: 10px; height:50px"></td>
                <td style="width: 330px; height:50px">
                </td>
                <td style="width: 330px; height:50px">
                </td>
                <td style="width: 10px; height:50px"></td>
            </tr>
            <tr>
                <td style="width: 10px; height:50px"></td>
                <td style="width: 330px; height:50px" colspan="2">
                    <pre><i>Catatan : <sup>*)</sup> Nilai Pembimbing 50% dan Nilai Penguji 50%</i></pre>
                </td>
                <td style="width: 10px; height:50px"></td>
            </tr>
        </table>
    </div>

    <div style="page-break-after: always;">
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px"></td>
                    <td style="text-align:center; ">
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('image\logo-untan.png'))) }}" height="100px">
                    </td>
                    <td style="text-align:center; width: 555px;">
                        <span><b>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN,</b></span>
                        <br>
                        <span><b>RISET DAN TEKNOLOGI</b></span>
                        <br>
                        <span><b>UNIVERSITAS TANJUNGPURA</b></span>
                        <br>
                        <span><b>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</b></span>
                        <br>
                        @if ( Auth::user()->prodi_id === 1)
                        <span><b>PROGRAM STUDI SISTEM INFORMASI</b></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span><b>PROGRAM STUDI SISTEM KOMPUTER</b></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span><b>PROGRAM STUDI BIOLOGI</b></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span><b>PROGRAM STUDI FISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span><b>PROGRAM STUDI GEOFISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span><b>PROGRAM STUDI MATEMATIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span><b>PROGRAM STUDI STATISTIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span><b>PROGRAM STUDI ILMU KELAUTAN</b></span>
                        @endif

                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="text-align:center">
                        @if ( Auth::user()->prodi_id === 1)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak Telepon/Fax (0561) 743949, e-mail : <span style="color: blue;"><u>sisfo@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>info@siskom.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>biology@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>maths1@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>labstatistika@fmipa.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>marinescience@untan.ac.id</u></span></span>
                        @endif

                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2">
                        <hr class="solid">
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2" style="text-align:center">
                        <span><b>Form Penilaian Seminar Hasil Penelitian Tugas Akhir</b></span>
                    </td>
                    <td></td>
                </tr>

            </tbody>

        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px">
                        <pre>Nama                :</pre>

                    </td>
                    <td colspan="2" style="width: 600px;">
                        <pre>{{Str::title($smp->mahasiswa->nama_lengkap)}}</pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px;">
                    </td>
                    <td style="width: 30px;">
                        <pre>NIM                  :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre>{{$smp->mahasiswa->nim}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Judul                 :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{$smp->tugasAkhir->judul}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Pembimbing I   :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{(rtrim($smp->tugasAkhir->dosen_pembimbing_1->nama_dosen,"."))}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Nilai                  :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>

                </tr>
            </tbody>
        </table>
        <table>
            <tbody>

                <tr>

                    <td colspan="5">
                        <table style="border: 1px solid black;border-collapse: collapse;">
                            <tr>
                                <th style="width:40px; text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>No</b></th>
                                <th style="width:500px;text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Parameter Penilaian</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Bobot (%)</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Nilai</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Nilai <br> Terbobot</b></th>
                            </tr>
                            @foreach($penilaian_pembimbing_1 as $key => $param)
                            <tr>
                                <td style="text-align: center; border: 1px solid black;">
                                    <span>{{$key+1}}</span>
                                </td>
                                <td style="padding-left:10px; white-space:normal; width: 100%;  border: 1px solid black;">
                                    <span id="paramet" style="font-size: small; ">{!!$param->parameterPenilaian->indikator!!}</span>
                                </td>
                                <td style="text-align: center;  border: 1px solid black;border-collapse: collapse;">
                                    <span>{!!$param->parameterPenilaian->persentase!!}%</span>
                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$nilai_pembimbing_1[$key]}}</span>
                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$bobot_pembimbing_1[$key]}}</span>
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td colspan="2" style="text-align: center;">
                                    <span>Total</span>
                                </td>
                                <td style=" text-align: center;  border: 1px solid black;">
                                    <span>100%</span>
                                </td>
                                <td style="text-align: center;  border: 1px solid black;border-collapse: collapse;">

                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$smp->total_nilai_pembimbing_1}}</span>
                                </td>

                            </tr>

                        </table>
                    </td>


                </tr>
                <tr>
                    <td colspan="2" style="width: 478px">
                        <span>NB : Nilai : 0 – 100</span>
                    </td>
                    <td colspan="2" rowspan="2" style="text-align:left">
                        <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 478px; height: 20px;">

                    </td>


                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px; height: 30px">
                    </td>
                    <td colspan="2">
                    </td>
                    <td colspan="2">
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                    </td>
                    <td colspan="2" style="width: 270px;">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_1->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_pembimbing_1->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_pembimbing_1->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_pembimbing_1->nip_nidk}}</span>
                        @endif
                    </td>
                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="page-break-after: always;">
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px"></td>
                    <td style="text-align:center; ">
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('image\logo-untan.png'))) }}" height="100px">
                    </td>
                    <td style="text-align:center; width: 555px;">
                        <span><b>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN,</b></span>
                        <br>
                        <span><b>RISET DAN TEKNOLOGI</b></span>
                        <br>
                        <span><b>UNIVERSITAS TANJUNGPURA</b></span>
                        <br>
                        <span><b>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</b></span>
                        <br>
                        @if ( Auth::user()->prodi_id === 1)
                        <span><b>PROGRAM STUDI SISTEM INFORMASI</b></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span><b>PROGRAM STUDI SISTEM KOMPUTER</b></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span><b>PROGRAM STUDI BIOLOGI</b></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span><b>PROGRAM STUDI FISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span><b>PROGRAM STUDI GEOFISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span><b>PROGRAM STUDI MATEMATIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span><b>PROGRAM STUDI STATISTIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span><b>PROGRAM STUDI ILMU KELAUTAN</b></span>
                        @endif

                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="text-align:center">
                        @if ( Auth::user()->prodi_id === 1)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak Telepon/Fax (0561) 743949, e-mail : <span style="color: blue;"><u>sisfo@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>info@siskom.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>biology@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>maths1@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>labstatistika@fmipa.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>marinescience@untan.ac.id</u></span></span>
                        @endif

                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2">
                        <hr class="solid">
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2" style="text-align:center">
                        <span><b>Form Penilaian Seminar Hasil Penelitian Tugas Akhir</b></span>
                    </td>
                    <td></td>
                </tr>

            </tbody>

        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px">
                        <pre>Nama                :</pre>

                    </td>
                    <td colspan="2" style="width: 600px;">
                        <pre>{{Str::title($smp->mahasiswa->nama_lengkap)}}</pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px;">
                    </td>
                    <td style="width: 30px;">
                        <pre>NIM                  :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre>{{$smp->mahasiswa->nim}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Judul                 :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{$smp->tugasAkhir->judul}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Pembimbing II  :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{(rtrim($smp->tugasAkhir->dosen_pembimbing_2->nama_dosen,"."))}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Nilai                  :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>

                </tr>
            </tbody>
        </table>
        <table>
            <tbody>

                <tr>

                    <td colspan="5">
                        <table style="border: 1px solid black;border-collapse: collapse;">
                            <tr>
                                <th style="width:40px; text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>No</b></th>
                                <th style="width:500px;text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Parameter Penilaian</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Bobot (%)</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Nilai</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Nilai <br> Terbobot</b></th>
                            </tr>
                            @foreach($penilaian_pembimbing_2 as $key => $param)
                            <tr>
                                <td style="text-align: center; border: 1px solid black;">
                                    <span>{{$key+1}}</span>
                                </td>
                                <td style="padding-left:10px; white-space:normal; width: 100%;  border: 1px solid black;">
                                    <span id="paramet" style="font-size: small; ">{!!$param->parameterPenilaian->indikator!!}</span>
                                </td>
                                <td style="text-align: center;  border: 1px solid black;border-collapse: collapse;">
                                    <span>{!!$param->parameterPenilaian->persentase!!}%</span>
                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$nilai_pembimbing_2[$key]}}</span>
                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$bobot_pembimbing_2[$key]}}</span>
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td colspan="2" style="text-align: center;">
                                    <span>Total</span>
                                </td>
                                <td style=" text-align: center;  border: 1px solid black;">
                                    <span>100%</span>
                                </td>
                                <td style="text-align: center;  border: 1px solid black;border-collapse: collapse;">

                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$smp->total_nilai_pembimbing_2}}</span>
                                </td>

                            </tr>

                        </table>
                    </td>


                </tr>
                <tr>
                    <td colspan="2" style="width: 478px">
                        <span>NB : Nilai : 0 – 100</span>
                    </td>
                    <td colspan="2" rowspan="2" style="text-align:left">
                        <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 478px; height: 20px;">

                    </td>


                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px; height: 30px">
                    </td>
                    <td colspan="2">
                    </td>
                    <td colspan="2">
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                    </td>
                    <td colspan="2" style="width: 270px;">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_2->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_pembimbing_2->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_pembimbing_2->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_pembimbing_2->nip_nidk}}</span>
                        @endif
                    </td>
                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="page-break-after: always;">
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px"></td>
                    <td style="text-align:center; ">
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('image\logo-untan.png'))) }}" height="100px">
                    </td>
                    <td style="text-align:center; width: 555px;">
                        <span><b>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN,</b></span>
                        <br>
                        <span><b>RISET DAN TEKNOLOGI</b></span>
                        <br>
                        <span><b>UNIVERSITAS TANJUNGPURA</b></span>
                        <br>
                        <span><b>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</b></span>
                        <br>
                        @if ( Auth::user()->prodi_id === 1)
                        <span><b>PROGRAM STUDI SISTEM INFORMASI</b></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span><b>PROGRAM STUDI SISTEM KOMPUTER</b></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span><b>PROGRAM STUDI BIOLOGI</b></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span><b>PROGRAM STUDI FISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span><b>PROGRAM STUDI GEOFISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span><b>PROGRAM STUDI MATEMATIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span><b>PROGRAM STUDI STATISTIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span><b>PROGRAM STUDI ILMU KELAUTAN</b></span>
                        @endif

                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="text-align:center">
                        @if ( Auth::user()->prodi_id === 1)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak Telepon/Fax (0561) 743949, e-mail : <span style="color: blue;"><u>sisfo@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>info@siskom.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>biology@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>maths1@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>labstatistika@fmipa.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>marinescience@untan.ac.id</u></span></span>
                        @endif

                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2">
                        <hr class="solid">
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2" style="text-align:center">
                        <span><b>Form Penilaian Seminar Hasil Penelitian Tugas Akhir</b></span>
                    </td>
                    <td></td>
                </tr>

            </tbody>

        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px">
                        <pre>Nama         :</pre>

                    </td>
                    <td colspan="2" style="width: 600px;">
                        <pre>{{Str::title($smp->mahasiswa->nama_lengkap)}}</pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px;">
                    </td>
                    <td style="width: 30px;">
                        <pre>NIM           :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre>{{$smp->mahasiswa->nim}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Judul          :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{$smp->tugasAkhir->judul}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Penguji I    :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{(rtrim($smp->tugasAkhir->dosen_penguji_1->nama_dosen,"."))}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Nilai           :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>

                </tr>
            </tbody>
        </table>
        <table>
            <tbody>

                <tr>

                    <td colspan="5">
                        <table style="border: 1px solid black;border-collapse: collapse;">
                            <tr>
                                <th style="width:40px; text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>No</b></th>
                                <th style="width:500px;text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Parameter Penilaian</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Bobot (%)</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Nilai</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Nilai <br> Terbobot</b></th>
                            </tr>
                            @foreach($penilaian_penguji_1 as $key => $param)
                            <tr>
                                <td style="text-align: center; border: 1px solid black;">
                                    <span>{{$key+1}}</span>
                                </td>
                                <td style="padding-left:10px; white-space:normal; width: 100%;  border: 1px solid black;">
                                    <span id="paramet" style="font-size: small; ">{!!$param->parameterPenilaian->indikator!!}</span>
                                </td>
                                <td style="text-align: center;  border: 1px solid black;border-collapse: collapse;">
                                    <span>{!!$param->parameterPenilaian->persentase!!}%</span>
                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$nilai_penguji_1[$key]}}</span>
                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$bobot_penguji_1[$key]}}</span>
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td colspan="2" style="text-align: center;">
                                    <span>Total</span>
                                </td>
                                <td style=" text-align: center;  border: 1px solid black;">
                                    <span>100%</span>
                                </td>
                                <td style="text-align: center;  border: 1px solid black;border-collapse: collapse;">

                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$smp->total_nilai_penguji_1}}</span>
                                </td>

                            </tr>

                        </table>
                    </td>


                </tr>
                <tr>
                    <td colspan="2" style="width: 478px">
                        <span>NB : Nilai : 0 – 100</span>
                    </td>
                    <td colspan="2" rowspan="2" style="text-align:left">
                        <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 478px; height: 20px;">

                    </td>


                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px; height: 30px">
                    </td>
                    <td colspan="2">
                    </td>
                    <td colspan="2">
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                    </td>
                    <td colspan="2" style="width: 270px;">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_penguji_1->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_penguji_1->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_penguji_1->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_penguji_1->nip_nidk}}</span>
                        @endif
                    </td>
                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px"></td>
                    <td style="text-align:center; ">
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('image\logo-untan.png'))) }}" height="100px">
                    </td>
                    <td style="text-align:center; width: 555px;">
                        <span><b>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN,</b></span>
                        <br>
                        <span><b>RISET DAN TEKNOLOGI</b></span>
                        <br>
                        <span><b>UNIVERSITAS TANJUNGPURA</b></span>
                        <br>
                        <span><b>FAKULTAS MATEMATIKA DAN ILMU PENGETAHUAN ALAM</b></span>
                        <br>
                        @if ( Auth::user()->prodi_id === 1)
                        <span><b>PROGRAM STUDI SISTEM INFORMASI</b></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span><b>PROGRAM STUDI SISTEM KOMPUTER</b></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span><b>PROGRAM STUDI KIMIA</b></span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span><b>PROGRAM STUDI BIOLOGI</b></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span><b>PROGRAM STUDI FISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span><b>PROGRAM STUDI GEOFISIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span><b>PROGRAM STUDI MATEMATIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span><b>PROGRAM STUDI STATISTIKA</b></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span><b>PROGRAM STUDI ILMU KELAUTAN</b></span>
                        @endif

                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="text-align:center">
                        @if ( Auth::user()->prodi_id === 1)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak Telepon/Fax (0561) 743949, e-mail : <span style="color: blue;"><u>sisfo@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 2)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>info@siskom.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 3)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 4)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 5)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>biology@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 6)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 7)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak</span>
                        @elseif ( Auth::user()->prodi_id === 8)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>maths1@untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 9)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>labstatistika@fmipa.untan.ac.id</u></span></span>
                        @elseif ( Auth::user()->prodi_id === 10)
                        <span style="font-size: 10;">Jalan Prof. Dr. H. Hadari Nawawi Pontianak, e-mail : <span style="color: blue;"><u>marinescience@untan.ac.id</u></span></span>
                        @endif

                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2">
                        <hr class="solid">
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2" style="text-align:center">
                        <span><b>Form Penilaian Seminar Hasil Penelitian Tugas Akhir</b></span>
                    </td>
                    <td></td>
                </tr>

            </tbody>

        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px">
                        <pre>Nama         :</pre>

                    </td>
                    <td colspan="2" style="width: 600px;">
                        <pre>{{Str::title($smp->mahasiswa->nama_lengkap)}}</pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px;">
                    </td>
                    <td style="width: 30px;">
                        <pre>NIM           :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre>{{$smp->mahasiswa->nim}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Judul          :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{$smp->tugasAkhir->judul}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>

                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Penguji II   :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%">
                        {{(rtrim($smp->tugasAkhir->dosen_penguji_2->nama_dosen,"."))}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre>Nilai           :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>

                </tr>
            </tbody>
        </table>
        <table>
            <tbody>

                <tr>

                    <td colspan="5">
                        <table style="border: 1px solid black;border-collapse: collapse;">
                            <tr>
                                <th style="width:40px; text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>No</b></th>
                                <th style="width:500px;text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Parameter Penilaian</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Bobot (%)</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Nilai</b></th>
                                <th style="text-align: center;  border: 1px solid black;border-collapse: collapse;"><b>Nilai <br> Terbobot</b></th>
                            </tr>
                            @foreach($penilaian_penguji_2 as $key => $param)
                            <tr>
                                <td style="text-align: center; border: 1px solid black;">
                                    <span>{{$key+1}}</span>
                                </td>
                                <td style="padding-left:10px; white-space:normal; width: 100%;  border: 1px solid black;">
                                    <span id="paramet" style="font-size: small; ">{!!$param->parameterPenilaian->indikator!!}</span>
                                </td>
                                <td style="text-align: center;  border: 1px solid black;border-collapse: collapse;">
                                    <span>{!!$param->parameterPenilaian->persentase!!}%</span>
                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$nilai_penguji_2[$key]}}</span>
                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$bobot_penguji_2[$key]}}</span>
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td colspan="2" style="text-align: center;">
                                    <span>Total</span>
                                </td>
                                <td style=" text-align: center;  border: 1px solid black;">
                                    <span>100%</span>
                                </td>
                                <td style="text-align: center;  border: 1px solid black;border-collapse: collapse;">

                                </td>
                                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                                    <span>{{$smp->total_nilai_penguji_2}}</span>
                                </td>

                            </tr>

                        </table>
                    </td>


                </tr>
                <tr>
                    <td colspan="2" style="width: 478px">
                        <span>NB : Nilai : 0 – 100</span>
                    </td>
                    <td colspan="2" rowspan="2" style="text-align:left">
                        <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 478px; height: 20px;">

                    </td>


                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px; height: 30px">
                    </td>
                    <td colspan="2">
                    </td>
                    <td colspan="2">
                    </td>

                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                    </td>
                    <td colspan="2" style="width: 270px;">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_penguji_2->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_penguji_2->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_penguji_2->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_penguji_2->nip_nidk}}</span>
                        @endif
                    </td>
                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
    </div>
    @endforeach
</body>

</html>