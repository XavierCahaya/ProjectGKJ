@extends('main/mainlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">

        <div class="flex justify-center items-center">
            <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-2xl">
                <h2 class="text-center text-2xl font-extrabold text-grey-100 text-shadow-sm text-shadow-black-400 mb-4">Form
                    Evaluasi Gereja</h2>

                @if (session('success_evaluasi') && session('form_evaluasi_submitted'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-bl">
                        {{ session('success_evaluasi') }}
                    </div>
                @endif

                <form action="{{ route('evaluasi_simpan') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="isi_evaluasi" class="block font-medium">Catatan : </label>
                        <p>*Form evaluasi hanya sebagai sarana bagi jemaat dalam menyampaikan pendapat atau kritik dan saran
                            yang berkaitan dengan peribadatan.</p>
                        <p>*Evaluasi yang sudah di kirim, akan ditinjau oleh admin Gereja dan akan masuk ke pembahasan rapat
                            majelis.</p>
                        <br>
                        <div>
                            <label for="nama" class="block font-medium">Nama</label>
                            <input type="text" name="nama" id="nama" placeholder="Masukan nama ( Wajib )"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                        <div>
                            <label for="nama" class="block font-medium">Isi Evaluasi</label>
                            <textarea name="isi_evaluasi" id="isi_evaluasi" rows="2" placeholder="Masukan isi evaluasi ( Wajib )"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                        Kirim
                    </button>
                    <div class="text-center">
                        <a href="{{ route('pelayanan') }}"
                            class="block w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2 rounded text-center">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
