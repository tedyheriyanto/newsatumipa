<!DOCTYPE html>
<html>
<head>
	<title>Surat Peminjaman Ruanga</title>
</head>
<body>
	<h5>Kepada {{Auth::user()->name}}, dengan nim:{{Auth::user()->nim_nip}}</h5>
	<p>Peminjaman ruangan yang anda lakukan pada tanggal @foreach ($ruangan as $item) {{ \Carbon\Carbon::parse($item->mulai)->translatedFormat('d F Y | H:i') }} @endforeach telah disetujui oleh wakil dekan, dengan data peminjaman sebagai berikut: 
		<br>Mulai: @foreach ($ruangan as $item) {{ \Carbon\Carbon::parse($item->mulai)->translatedFormat('d F Y | H:i') }} @endforeach 
		<br>Selesai: @foreach ($ruangan as $item) {{ \Carbon\Carbon::parse($item->selesai)->translatedFormat('d F Y | H:i') }} @endforeach
		<br>Nama Ruangan: @foreach ($ruangan as $item)    {{ $item->ruangan->nama_ruangan }} @endforeach
		<br>Kode Ruangan: @foreach ($ruangan as $item)    {{ $item->ruangan->kode_ruangan }} @endforeach
		<br>Jenis Gedung: @foreach ($ruangan as $item)    {{ $item->ruangan->jenis_gedung }} @endforeach
	</p>
	<br>
	<h5>Sekian dan terima kasih</h5>
</body>
</html>