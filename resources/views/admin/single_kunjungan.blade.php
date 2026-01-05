<!DOCTYPE html>
<html>
<head>
    <title>Data Kunjungan Jemaat</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .box { border: 1px solid #000; padding: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Permohonan Kunjungan Doa</h2>
    <div class="box">
        <p><strong>Permohonan dari :</strong></p>
        <p>{{ $kunjungan->nama }}</p>
        <p><strong>nomor</strong></p>
        <p>{{ $kunjungan->nomor }}</p>
        <p><strong>Blok : </strong></p>
        <p>{{ $kunjungan->blok }}</p>
        <p><strong>Alamat :</strong></p>
        <p>{{ $kunjungan->alamat }}</p>
        <p><strong>Tanggal bisa dikunjungi :</strong></p>
        <p>{{\Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->locale('id')->isoFormat('D MMMM YYYY') }}</p>
        <p><strong>Waktu Formulir Dikirim :</strong> {{ $kunjungan->created_at->format('d M Y, H:i') }}</p>
    </div>
</body>
</html>
