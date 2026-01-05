@extends('main/adminlayout')

@section('container')

<!-- Pastikan hanya konten utama yang mendapat padding-top -->
<div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">

    <div class="max-w-7xl mx-auto">
        
        <!-- Header Section -->
        <div class="flex justify-center mb-6">
            <div class="w-full max-w-2xl bg-blue-500 text-white rounded-lg shadow-md shadow-white p-6 text-center">
                <h3 class="text-xl font-bold">Input Data Informasi Terkini</h3>
            </div>
        </div>

        <!-- Form Section -->
        <div class="flex justify-center space-x-50">
            
            <div class="w-full max-w-2xl bg-white shadow-lg rounded-lg p-6 mt-4">
                <h4 class="text-lg font-semibold mb-4">Form Informasi Terkini</h4>
                
                @if(session('success_terkini'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success_terkini') }}
                    </div>
                @endif
                
                <!-- Form Input -->
                <form action="{{ route('wartaterkini_simpan') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="nama_terkini" class="block font-medium">Nama Informasi Terkini</label>
                        <input type="text" name="nama_terkini" id="nama_terkini" placeholder="Masukan nama informasi ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="nama" class="block font-medium">Nama</label>
                        <input type="text" name="nama" id="nama"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="blok" class="block font-medium">Warga Blok</label>
                        <select name="blok" id="blok"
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
                        <input type="text" name="tempat" id="tempat"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="alamat" class="block font-medium">Alamat</label>
                        <input type="text" name="alamat" id="alamat"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="tanggal" class="block font-medium">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="jam" class="block font-medium">Jam</label>
                        <input type="time" name="jam" id="jam"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="keterangan" class="block font-medium">Keterangan Tambahan</label>
                        <textarea name="keterangan" id="keterangan" rows="2" placeholder="Masukan Keterangan ( Wajib )"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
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
