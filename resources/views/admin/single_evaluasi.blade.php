<!DOCTYPE html>
<html>
<head>
    <title>Data Evaluasi Jemaat</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .box { border: 1px solid #000; padding: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Evaluasi Jemaat</h2>
    <div class="box">
        <p><strong>Evaluasi dari:</strong></p>
        <p>{{ $evaluasi->nama }}</p>
        <p><strong>Isi Evaluasi:</strong></p>
        <p>{{ $evaluasi->isi_evaluasi }}</p>
        <p><strong>Waktu Evaluasi Dikirim:</strong> {{ $evaluasi->created_at->format('d M Y, H:i') }}</p>
    </div>
</body>
</html>
