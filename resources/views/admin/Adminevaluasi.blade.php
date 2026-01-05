@extends('main/adminlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
        <div class="container mx-auto p-4">

            <h2 class="text-center text-3xl font-extrabold text-white text-shadow-md text-shadow-black">Data Evaluasi
                Jemaat</h2>
                <br>
            @if ($dataEvaluasi->isEmpty())
                <div class='text-center'>
                    <br><br>
                    <p class="text-gray-500">Belum ada evaluasi yang masuk.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($dataEvaluasi as $evaluasi)
                        <div class="bg-white shadow-lg rounded-lg p-6">
                            <p class="text-gray-800 text-lg mb-2">Evaluasi dari :
                                {{ $evaluasi->nama }}
                            </p>
                            <p class="text-gray-800 text-lg mb-2">
                                "{{ $evaluasi->isi_evaluasi }}"
                            </p>
                            <br>
                            <p class="text-sm text-gray-500">Tanggal evaluasi masuk :
                                {{ \Carbon\Carbon::parse($evaluasi->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}
                            </p>
                            <a href="{{ route('cetak_evaluasi', ['id' => $evaluasi->id]) }}"
                                class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                                Cetak PDF
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

            <br><br>

            <h2 class="text-center text-3xl font-extrabold text-white text-shadow-md text-shadow-black">Data
                Kunjungan Jemaat</h2>
                <br>
            @if ($dataKunjungan->isEmpty())
                <div class='text-center'>
                    <br><br>
                    <p class="text-gray-500">Belum ada formulir kunjungan yang masuk.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($dataKunjungan as $kunjungan)
                        <div class="bg-white shadow-lg rounded-lg p-6">
                            <p class="text-gray-800 text-lg mb-2">Permohonan dari :
                                {{ $kunjungan->nama }}
                            </p>
                            <p class="text-gray-800 text-lg mb-2">Nomor :
                                "{{ $kunjungan->nomor }}"
                            </p>
                            <p class="text-gray-800 text-lg mb-2">Blok :
                                "{{ $kunjungan->blok }}"
                            </p>
                            <p class="text-gray-800 text-lg mb-2">Alamat :
                                "{{ $kunjungan->alamat }}"
                            </p>
                            <p class="text-gray-800 text-lg mb-2">Tanggal bisa dikunjungi :
                                "{{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->locale('id')->isoFormat('D MMMM YYYY') }}"
                            </p>
                            <br>
                            <p class="text-sm text-gray-500">Tanggal kunjungan masuk :
                            {{ \Carbon\Carbon::parse($kunjungan->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}
                            </p>
                            <a href="{{ route('cetak_kunjungan', ['id' => $kunjungan->id]) }}"
                                class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                                Cetak PDF
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
