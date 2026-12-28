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
                        <span><b>BERITA ACARA SIDANG SARJANA</b></span>
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="2" style="width: 555px;">
                        <br>
                        Pada hari {{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedFormat('l')}},
                        Tanggal <b>{{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedFormat('d F Y')}}</b>,
                        telah dilaksanakan Sidang Sarjana oleh Tim Penguji terhadap mahasiswa :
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
                        <pre>Nama                       :</pre>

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
                        <pre>NIM                         :</pre>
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
                        <pre>Judul Tugas Akhir   :</pre>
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
                    <td style="width: 30px;height: 30px;">
                        <pre>Nilai Ujian               :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre>{{$smp->total_nilai_akhir}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td>
                    </td>
                    <td colspan="3">
                        <p>Mahasiswa yang bersangkutan dinyatakan
                            <b>{{ $smp->total_nilai_akhir < $standar ? 'TIDAK LULUS' : 'LULUS' }}</b>
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="3" style="text-align:right">
                        <span style="padding-right:70px;">Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                    </td>

                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
        <table>
            <tbody>
                <tr>
                    <td style="width: 10px; height:30">
                    </td>
                    <td colspan="2" style="width: 350px; text-align:right;">
                        <span>TIM</span>
                    </td>
                    <td colspan="2" style="width: 350px">
                        <span>PENGUJI</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center;">
                        <p>Ketua,</p>
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center;">
                        <p>Sekretaris,</p>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; height:35px;">
                    </td>
                    <td colspan="2" style="width: 350px;">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center;">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_1->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_pembimbing_1->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_pembimbing_1->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_pembimbing_1->nip_nidk}}</span>
                        @endif
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center;">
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
                    <td colspan="2" style="width: 350px; text-align:center;">
                        <p>Penguji Pertama,</p>
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center;">
                        <p>Penguji Kedua,</p>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; height:35px;">

                    </td>
                    <td colspan="2" style="width: 350px;">

                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center;">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_penguji_1->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_penguji_1->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$smp->tugasAkhir->dosen_penguji_1->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$smp->tugasAkhir->dosen_penguji_1->nip_nidk}}</span>
                        @endif
                    </td>
                    <td colspan="2" style="width: 350px; text-align:center;">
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
                        Dekan Fakultas MIPA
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
                        @foreach($dekan as $dkn)
                        <span><u>{{(rtrim($dkn->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($dkn->nip_nidk, 0, 2) === '88')
                        <span>NIDK. {{$dkn->nip_nidk}}</span>
                        @else
                        <span>NIP. {{$dkn->nip_nidk}}</span>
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
                        <span><b>REKAPITULASI NILAI SIDANG SARJANA</b></span>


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
                    <td colspan="3" style="width: 630px; height:10px">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">

                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;">Nama                          :</pre>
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
                        <pre style="padding-bottom: 10px;">NIM                            :</pre>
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
                        <pre style="padding-bottom: 10px;">Jurusan/Prodi              :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="padding-bottom: 10px;">{{$smp->mahasiswa->prodi->nama_prodi}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;">Hari, Tanggal Ujian    :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="padding-bottom: 10px;">{{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedFormat('l')}}, {{Carbon\Carbon::parse($smp->tanggal_pelaksanaan)->translatedFormat('d F Y')}}</pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 20px;">Judul                           :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                        <pre style="white-space:normal; width:100%; padding-bottom: 20px;">
                        {{$smp->tugasAkhir->judul}}
                        </pre>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;">Tim Penguji                :</pre>
                    </td>
                    <td>
                        <pre style="padding-bottom: 10px;">1. {{(rtrim($smp->tugasAkhir->dosen_pembimbing_1->nama_dosen,"."))}}</pre>
                    </td>
                    <td>
                        <span>(Ketua)</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;"></pre>
                    </td>
                    <td>
                        <pre style="padding-bottom: 10px;">2. {{(rtrim($smp->tugasAkhir->dosen_pembimbing_2->nama_dosen,"."))}}</pre>
                    </td>
                    <td>
                        <span>(Sekretaris)</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;"></pre>
                    </td>
                    <td>
                        <pre style="padding-bottom: 10px;">3. {{(rtrim($smp->tugasAkhir->dosen_penguji_1->nama_dosen,"."))}} </pre>
                    </td>
                    <td>
                        <span>(Penguji Pertama)</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;"></pre>
                    </td>
                    <td>
                        <pre style="padding-bottom: 10px;">4. {{(rtrim($smp->tugasAkhir->dosen_penguji_2->nama_dosen,"."))}}</pre>
                    </td>
                    <td>
                        <span>(Penguji Kedua)</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td style="width: 30px;">
                        <pre style="padding-bottom: 10px;">Nilai Sidang Sarjana   :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
            </tbody>
        </table>
        <table style="border: 1px solid black;border-collapse: collapse; padding-left: 18px;">
            <tr>
                <th style="text-align: center; width:450px;  border: 1px solid black;border-collapse: collapse;"><b>Penilai</b></th>
                <th style="text-align: center; width:50px; border: 1px solid black;border-collapse: collapse;"><b>Nilai</b></th>
                <th style="text-align: center; width:80px; border: 1px solid black;border-collapse: collapse;"><b>Total Nilai</b></th>
                <th style="text-align: center; width:80px;  border: 1px solid black;border-collapse: collapse;"><b>Rata-rata</b></th>
            </tr>
            <tr>
                <td style="white-space:normal; width:100%;  border: 1px solid black;border-collapse: collapse;">
                    <p>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_1->nama_dosen,"."))}}</p>
                </td>
                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_pembimbing_1}}</p>
                </td>
                <td rowspan="4" style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_pembimbing_1+$smp->total_nilai_pembimbing_2+$smp->total_nilai_penguji_1+$smp->total_nilai_penguji_2}}</p>
                </td>
                <td rowspan="4" style="text-align: center;  border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_akhir}}</p>
                </td>
            </tr>
            <tr>
                <td style=" border: 1px solid black;border-collapse: collapse;">
                    <p>{{(rtrim($smp->tugasAkhir->dosen_pembimbing_2->nama_dosen,"."))}}</p>
                </td>
                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_pembimbing_2}}</p>
                </td>
            </tr>
            <tr>
                <td style=" border: 1px solid black;border-collapse: collapse;">
                    <p>{{(rtrim($smp->tugasAkhir->dosen_penguji_1->nama_dosen,"."))}}</p>
                </td>
                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_penguji_1}}</p>
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid black;border-collapse: collapse;">
                    <p>{{(rtrim($smp->tugasAkhir->dosen_penguji_2->nama_dosen,"."))}}</p>
                </td>
                <td style="text-align: center; border: 1px solid black;border-collapse: collapse;">
                    <p>{{$smp->total_nilai_penguji_2}}</p>
                </td>
            </tr>

        </table>
        <table>
            <tr>
                <td style="width: 10px"></td>
                <td style="width: 330px"></td>
                <td style="width: 330px; height: 30px; text-align:center">
                    <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                </td>
                <td style="width: 10px"></td>
            </tr>
            <tr>
                <td style="width: 10px"></td>
                <td style="width: 330px">
                </td>
                <td style="width: 330px; text-align:center;">
                    <span>Ketua Tim Penguji</span>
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
                <td style="width: 330px;">
                </td>
                <td style="width: 330px; text-align:center;">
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
                        <span><b>FORM PENILAIAN SIDANG SARJANA</b></span>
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
                        <pre>Dosen Penguji  :</pre>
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
                        <pre>Nilai                 :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>

                </tr>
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
            </tbody>
        </table>

        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                        <span>NB : Nilai : 0 – 100</span>
                    </td>
                    <td colspan="2" rowspan="2" style="width: 270px; text-align:center;">
                        <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                        <br>
                        <span>Penguji,</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px ">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px; height: 50px;">
                    </td>
                    <td colspan="2" style="width: 270px ">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                    </td>
                    <td colspan="2" style="width: 270px; text-align:center;">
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
                        <span><b>FORM PENILAIAN SIDANG SARJANA</b></span>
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
                        <pre>Dosen Penguji  :</pre>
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
                        <pre>Nilai                 :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>

                </tr>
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
            </tbody>
        </table>

        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                        <span>NB : Nilai : 0 – 100</span>
                    </td>
                    <td colspan="2" rowspan="2" style="width: 270px; text-align:center;">
                        <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                        <br>
                        <span>Penguji,</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px ">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px; height: 50px;">
                    </td>
                    <td colspan="2" style="width: 270px ">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                    </td>
                    <td colspan="2" style="width: 270px; text-align:center;">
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
                        <span><b>FORM PENILAIAN SIDANG SARJANA</b></span>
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
                        <pre>Dosen Penguji  :</pre>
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
                        <pre>Nilai                 :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>

                </tr>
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
            </tbody>
        </table>

        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                        <span>NB : Nilai : 0 – 100</span>
                    </td>
                    <td colspan="2" rowspan="2" style="width: 270px; text-align:center;">
                        <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                        <br>
                        <span>Penguji,</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px ">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px; height: 50px;">
                    </td>
                    <td colspan="2" style="width: 270px ">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                    </td>
                    <td colspan="2" style="width: 270px; text-align:center;">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_penguji_1->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_pembimbing_2->nip_nidk, 0, 2) === '88')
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
                        <span><b>FORM PENILAIAN SIDANG SARJANA</b></span>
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
                        <pre>Dosen Penguji  :</pre>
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
                        <pre>Nilai                 :</pre>
                    </td>
                    <td colspan="2" style="width: 500px;">
                    </td>
                    <td style="width: 10px"></td>

                </tr>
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
            </tbody>
        </table>

        <table>
            <tbody>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                        <span>NB : Nilai : 0 – 100</span>
                    </td>
                    <td colspan="2" rowspan="2" style="width: 270px; text-align:center;">
                        <span>Pontianak, {{Carbon\Carbon::now()->translatedFormat('d F Y')}}</span>
                        <br>
                        <span>Penguji,</span>
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px ">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px; height: 50px;">
                    </td>
                    <td colspan="2" style="width: 270px ">
                    </td>
                    <td style="width: 10px"></td>
                </tr>
                <tr>
                    <td style="width: 10px">
                    </td>
                    <td colspan="2" style="width: 430px">
                    </td>
                    <td colspan="2" style="width: 270px; text-align:center;">
                        <span><u>{{(rtrim($smp->tugasAkhir->dosen_penguji_2->nama_dosen,"."))}}</u></span>
                        <br>
                        @if (substr($smp->tugasAkhir->dosen_pembimbing_2->nip_nidk, 0, 2) === '88')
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