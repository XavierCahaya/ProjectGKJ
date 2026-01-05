@extends('main/adminlayout')

@section('container')

<div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-center mb-6">
            <div class="w-full max-w-2xl bg-blue-500 text-white rounded-lg shadow-md shadow-white p-6 text-center">
                <h3 class="text-xl font-bold">Input Data Kegiatan Bulan Ini</h3>
            </div>
        </div>
        <div class="flex justify-center space-x-50">
            <div class="w-full max-w-2xl bg-white shadow-lg rounded-lg p-6 mt-4">
                <h4 class="text-lg font-semibold mb-4">Form Kegiatan</h4>
                
                <form action="{{ route('wartakegiatan_simpan') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="nama_kegiatan" class="block font-medium">Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" id="nama_kegiatan" placeholder="Masukan nama kegiatan ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="blok" class="block font-medium">Warga Blok</label>
                        <select name="blok" id="blok" placeholder="Masukan blok ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="Semua Blok">Semua Blok</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                    <div>
                        <label for="tempat" class="block font-medium">Tempat</label>
                        <input type="text" name="tempat" id="tempat" placeholder="Masukan tempat ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="alamat" class="block font-medium">Alamat</label>
                        <input type="text" name="alamat" id="alamat" placeholder="Masukan alamat ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="tanggal" class="block font-medium">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" placeholder="Masukan Tanggal ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="jam" class="block font-medium">Jam</label>
                        <input type="time" name="jam" id="jam" placeholder="Masukan Jam (Wajib)"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="keterangan" class="block font-medium">Keterangan Tambahan</label>
                        <textarea name="keterangan" id="keterangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                        Simpan
                    </button>
                    <div class="flex justify-center items-center">
                        <button onclick="window.history.back()" class="bg-red-600 text-white py-2 px-71 rounded hover:bg-red-700 transition">
                            Kembali
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection
