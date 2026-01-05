@extends('main/mainlayout')

@section('container')

    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-20">
        <div class="max-w-7xl mx-auto">
            <div class="mb-5 ml-2">
                <button onclick="window.history.back()"
                    class="bg-red-600 text-white py-1 px-10 rounded hover:bg-red-700 transition">
                    Kembali
                </button>
            </div>

            <h2 class="text-center text-xl font-extrabold text-white text-shadow-lg text-shadow-black-400 mb-5">Daftar
                Renungan</h2>
                @if ($dataRenungan->isEmpty())
                    <div class='text-center'>
                        <br><br>
                        <p class="text-lg font-serif text-white text-shadow-lg text-shadow-black-400">( Mohon Maaf, Belum Ada Renungan Saat Ini. Tunggu Beberapa Hari Lagi Ya...)</p>
                    </div>
                @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($dataRenungan as $renungan)
                        <div class="bg-white shadow-lg rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $renungan->judul_renungan }}</h3>
                            <p class="text-gray-600 mb-3">{{ $renungan->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                            <a href="{{ asset('uploads/' . $renungan->file) }}" class="text-blue-600 hover:underline"
                                target="_blank">
                                Untuk membuka file
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

@endsection
