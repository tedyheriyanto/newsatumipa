<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bukti Peminjaman - {{ Auth::user()->email }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif,
        }
        .padding-col {
            padding: 4px
        }
    </style>
</head>

<body>
    <div class="mx-4 mt-4" id="cancel-row">
        <h4 class="text-center fw-bold" style="color: #02202c">Data Riwayat Peminjaman Aset Laboratorium</h4>
        @foreach ($_get_lab_temp as $_lab)
        <h6 class="fw-bold text-base" style="color: #0a6386; font-size: 15px; margin-bottom: 10px">
            {{ $_lab->nama_lab }}</h6>
        <div class="widget-content widget-content-area br-8">
            <table class="table rounded table-striped "
                style="white-space: nowrap; overflow-x: hidden;  font-size: 10px; color: #515365">
                <thead style="background-color: #EAF1FFBD;">
                    <tr>
                        <th class="padding-col">No</th>
                        <th class="padding-col">Nama Aset</th>
                        <th class="padding-col">Jumlah</th>
                        <th class="padding-col">Status</th>
                        <th class="padding-col">Tanggal Peminjaman</th>
                        <th class="padding-col">Tanggal Pengembalian</th>
                    </tr>
                </thead>
                <tbody style="background-color: #ffffffbd">
                    <?php $i = 0; ?>
                    @foreach ($_detail_cart as $_cart)
                    @if ($_cart->aset->laboratorium_id === $_lab->id)
                    <?php $i += 1; ?>
                    <tr>
                        <td class="padding-col">{{ $i }}</td>
                        <td class="padding-col">{{ $_cart->aset->nama_aset }}</td>
                        <td class="padding-col">
                            {{ $_cart->jumlah }}
                        </td>
                        {{-- @if ($_cart->status === 'Tertunda') text-info @endif --}}
                        <td class="padding-col">
                            <p> Sudah dikembalikan </p>
                        </td>
                        <td class="padding-col">{{ $_cart->tanggal_pinjam }}</td>
                        <td class="padding-col">{{ $_cart->tanggal_harus_kembali }}</td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>

            </table>
        </div>
        @endforeach
        {{-- javascript:void(0) --}}
    </div>
    @if (!$_get_lab_temp)
    <div class="alert alert-arrow-right alert-icon-right alert-light-success alert-dismissible fade show mb-4"
        role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="feather feather-alert-circle">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12" y2="16"></line>
        </svg>
        <strong>Hai </strong>{{ auth()->user()->name }}, anda belum meminjam sesuatu.
    </div>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>
</body>

</html>
