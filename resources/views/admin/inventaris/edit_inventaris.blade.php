@extends('main/adminlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
        <br>
        <div class="flex justify-center space-x-50 mb-6">
            <div class="w-full max-w-2xl bg-blue-500 text-white rounded-lg shadow-md shadow-white p-6 text-center">
                <h3 class="text-xl font-bold">Edit Data Inventaris</h3>
            </div>
        </div>
        <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-2xl mx-auto">
            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.inventaris.update', $dataInventaris->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-medium">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $dataInventaris->nama_barang) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 te" placeholder="Masukan nama barang ( Wajib )"
                        required>
                </div>

                <div>
                    <label class="block font-medium">Nomor Barang</label>
                    <input type="number" name="nomor_barang" value="{{ old('nomor', $dataInventaris->nomor_barang) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="kepemilikan" class="block font-medium">Kepemilikan ( Wajib )</label>
                    <select name="kepemilikan"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">Komisi</option>
                        <option value="komisi_rumah_tangga"
                            {{ old('kepemilikan', $dataInventaris->kepemilikan) == 'komisi_rumah_tangga' ? 'selected' : '' }}>
                            Komisi Rumah Tangga
                        </option>
                        <option value="komisi_anak"
                            {{ old('kepemilikan', $dataInventaris->kepemilikan) == 'komisi_anak' ? 'selected' : '' }}>Komisi
                            Anak</option>
                        <option value="komisi_multimedia"
                            {{ old('kepemilikan', $dataInventaris->kepemilikan) == 'komisi_multimedia' ? 'selected' : '' }}>
                            Komisi Multimedia
                        </option>
                        <option value="komisi_seni_budaya"
                            {{ old('kepemilikan', $dataInventaris->kepemilikan) == 'komisi_seni_budaya' ? 'selected' : '' }}>
                            Komisi Seni Budaya
                        </option>
                        <option value="komisi_pralenan"
                            {{ old('kepemilikan', $dataInventaris->kepemilikan) == 'komisi_pralenan' ? 'selected' : '' }}>
                            Komisi Pralenan</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium">Jumlah</label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $dataInventaris->jumlah) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
                        Update
                    </button>
                    <a href="{{ route('admin_inv') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-1 px-4 rounded">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
