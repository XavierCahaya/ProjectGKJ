@extends('main/adminlayout')

@section('container')

    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">
        <br>
        <div class="flex justify-center items-center">
            <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-2xl">
                <h2 class="text-center text-2xl font-bold mb-4">Input Data Inventaris</h2>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-bl">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('rute_simpan_inventaris') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="nama_barang" class="block font-medium">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 te" placeholder="Masukan nama barang ( Wajib )"
                            required>
                    </div>

                    <div>
                        <label for="nomor_barang" class="block font-medium">Nomor Barang</label>
                        <input type="number" name="nomor_barang" id="nomor_barang"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="kepemilikan" class="block font-medium">Kepemilikan ( Wajib )</label>
                        <select name="kepemilikan" id="kepemilikan"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Komisi</option>
                            <option value="komisi_rumah_tangga">Komisi Rumah Tangga</option>
                            <option value="komisi_anak">Komisi Anak</option>
                            <option value="komisi_multimedia">Komisi Multimedia</option>
                            <option value="komisi_seni_budaya">Komisi Seni Budaya</option>
                            <option value="komisi_pralenan">Komisi Pralenan</option>
                        </select>
                    </div>

                    <div>
                        <label for="jumlah" class="block font-medium">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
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
@endsection