@extends('main/adminlayout')

@section('container')

    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
        <br>
        <div class="flex justify-center space-x-50 mb-6">
            <div class="w-full max-w-2xl bg-blue-500 text-white rounded-lg shadow-md shadow-white p-6 text-center">
                <h3 class="text-xl font-bold">Edit Data Kegiatan</h3>
            </div>
        </div>

        <div class="flex justify-center space-x-50">
            <div class="w-full max-w-2xl bg-white shadow-lg rounded-lg p-6 mt-4">
                <h4 class="text-lg font-semibold mb-4">Form Kegiatan</h4>

                <form action="{{ route('warta_kegiatan_update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="id" value="{{ $WartaKegiatan->id }}">
                    <div>
                        <label for="nama_kegiatan" class="block font-medium">Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" id="nama_kegiatan"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ $WartaKegiatan->nama_kegiatan }}" required>
                    </div>
                    <div>
                        <label for="blok" class="block font-medium">Warga Blok</label>
                        <select name="blok" id="blok"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="" {{ $WartaKegiatan->blok == '' ? 'selected' : '' }}>Pilih Blok</option>
                            <option value="Semua Blok" {{ $WartaKegiatan->blok == 'Semua Blok' ? 'selected' : '' }}>Semua Blok
                            </option>
                            <option value="A" {{ $WartaKegiatan->blok == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ $WartaKegiatan->blok == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ $WartaKegiatan->blok == 'C' ? 'selected' : '' }}>C</option>
                            <option value="D" {{ $WartaKegiatan->blok == 'D' ? 'selected' : '' }}>D</option>
                            <option value="E" {{ $WartaKegiatan->blok == 'E' ? 'selected' : '' }}>E</option>
                        </select>
                    </div>
                    <div>
                        <label for="tempat" class="block font-medium">Tempat</label>
                        <input type="text" name="tempat" id="tempat"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ $WartaKegiatan->tempat }}" required>
                    </div>
                    <div>
                        <label for="alamat" class="block font-medium">Alamat</label>
                        <input type="text" name="alamat" id="alamat"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ $WartaKegiatan->alamat }}" required>
                    </div>
                    <div>
                        <label for="tanggal" class="block font-medium">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ $WartaKegiatan->tanggal }}" required>
                    </div>
                    <div>
                        <label for="jam" class="block font-medium">Jam</label>
                        <input type="time" name="jam" id="jam"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ $WartaKegiatan->jam }}" required>
                    </div>
                    <div>
                        <label for="keterangan" class="block font-medium">Keterangan Tambahan</label>
                        <textarea name="keterangan" id="keterangan" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $WartaKegiatan->keterangan }}</textarea>
                    </div>
                    <div class="flex justify-between space-x-4 mt-4">
                        <a href="{{ route('admin_warta') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-1 px-4 rounded">
                            Kembali
                        </a>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1 px-4 rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection