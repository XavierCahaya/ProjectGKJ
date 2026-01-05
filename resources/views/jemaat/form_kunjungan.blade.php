@extends('main/mainlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16 pb-10">
        <div class="flex justify-center items-center">
            <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-2xl">
                <h2 class="text-center text-2xl font-extrabold text-black text-shadow-sm text-shadow-black-400 mb-4">Form
                    Kunjungan Doa</h2>

                @if (session('success_kunjungan') && session('form_kunjungan_submitted'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-bl">
                        {{ session('success_kunjungan') }}
                    </div>
                @endif

                <form action="{{ route('kunjungan_simpan') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="nama" class="block font-medium">Nama</label>
                        <input type="text" name="nama" id="nama" placeholder="Masukan nama ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>
                    <div>
                        <label for="nomor" class="block font-medium">Nomor</label>
                        <input type="text" name="nomor" id="nomor" placeholder="Masukan nomor ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>
                    <div>
                        <label for="blok" class="block font-medium">Pilih Blok ( Wajib )</label>
                        <select name="blok" id="blok"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Blok :</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                    <div>
                        <label for="alamat" class="block font-medium">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="2" placeholder="Masukan alamat lengkap ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required></textarea>
                    </div>
                    <div>
                        <label for="tanggal_kunjungan" class="block font-medium">Tanggal Bisa Dikunjungi : </label>
                        <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                        Kirim
                    </button>
                    <div class="w-full text-center">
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
