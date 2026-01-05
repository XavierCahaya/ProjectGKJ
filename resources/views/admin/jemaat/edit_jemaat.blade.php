@extends('main/adminlayout')

@section('container')

    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">
        <div class="px-6 mx-auto max-w-5xl py-6">
            <div class="mb-8">
                <div>
                    <h1 class="text-3xl font-extrabold text-white text-shadow-lg text-shadow-black-400">Edit Data Jemaat</h1>
                    <p class="text-lg text-white text-shadow-lg text-shadow-black-400 mt-1">Perbarui informasi data jemaat
                    </p>
                </div>
            </div>
            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan dalam pengisian:</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Form Card -->
            <div class="bg-white shadow-xl rounded-lg overflow-hidden">

                <form action="{{ route('admin_jemaat_update', $dataJemaat->id) }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')

                    <!-- Section 1: Data Pribadi -->
                    <div class="mb-8">
                        <div class="flex items-center mb-6">

                            <h3 class="text-xl font-semibold text-gray-800">Data Pribadi</h3>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama" value="{{ old('nama', $dataJemaat->nama) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('nama') border-red-300 @enderror"
                                    placeholder="Masukkan nama lengkap ( Wajib )" required>
                                @error('nama')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nomor Induk<span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="nomor_induk"
                                        value="{{ old('nomor_induk', $dataJemaat->nomor_induk) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('nama') border-red-300 @enderror"
                                        placeholder="Masukkan nomor induk ( Wajib )" required>
                                    @error('nama')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nama Kepala Keluarga <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="nama_kepala_keluarga"
                                        value="{{ old('nama_kepala_keluarga', $dataJemaat->nama_kepala_keluarga) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('nama_kepala_keluarga') border-red-300 @enderror"
                                        placeholder="Masukkan nama kepala keluarga ( Wajib )" required>
                                    @error('nama_kepala_keluarga')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Tanggal Lahir ( Wajib ) <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" name="tanggal_lahir"
                                        value="{{ old('tanggal_lahir', $dataJemaat->tanggal_lahir) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('tanggal_lahir') border-red-300 @enderror"
                                        required>
                                    @error('tanggal_lahir')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Jenis Kelamin ( Wajib ) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="jenis_kelamin"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('jenis_kelamin') border-red-300 @enderror"
                                        required>
                                        <option value="">Pilih jenis kelamin ( Wajib )</option>
                                        <option value="L"
                                            {{ old('jenis_kelamin', $dataJemaat->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                                            Laki-laki</option>
                                        <option value="P"
                                            {{ old('jenis_kelamin', $dataJemaat->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                                            Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Status Pernikahan ( Wajib ) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="status"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('status') border-red-300 @enderror"
                                        required>
                                        <option value="">Pilih status pernikahan ( Wajib )</option>
                                        <option value="Kawin"
                                            {{ old('status', $dataJemaat->status) == 'Kawin' ? 'selected' : '' }}>Kawin
                                        </option>
                                        <option value="Belum Kawin"
                                            {{ old('status', $dataJemaat->status) == 'Belum Kawin' ? 'selected' : '' }}>
                                            Belum Kawin</option>
                                        <option value="Cerai"
                                            {{ old('status', $dataJemaat->status) == 'Cerai' ? 'selected' : '' }}>Cerai
                                        </option>
                                        <option value="Janda/Duda"
                                            {{ old('status', $dataJemaat->status) == 'Janda/Duda' ? 'selected' : '' }}>
                                            Janda/Duda</option>
                                    </select>
                                    @error('status')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Status Hidup ( Wajib ) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="status_hidup"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('status_hidup') border-red-300 @enderror"
                                        required>
                                        <option value="">Pilih status kehidupan ( Wajib )</option>
                                        <option value="Hidup"
                                            {{ old('status_hidup', $dataJemaat->status_hidup) == 'Hidup' ? 'selected' : '' }}>
                                            Hidup</option>
                                        <option value="Meninggal"
                                            {{ old('status_hidup', $dataJemaat->status_hidup) == 'Meninggal' ? 'selected' : '' }}>
                                            Meninggal</option>
                                    </select>
                                    @error('status_hidup')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Ayah</label>
                                <input type="text" name="ayah" value="{{ old('ayah', $dataJemaat->ayah) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                    placeholder="Masukkan nama ayah">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Ibu</label>
                                <input type="text" name="ibu" value="{{ old('ibu', $dataJemaat->ibu) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                    placeholder="Masukkan nama ibu">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Suami</label>
                                <input type="text" name="suami" value="{{ old('suami', $dataJemaat->suami) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                    placeholder="Masukkan nama suami (jika ada)">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Istri</label>
                                <input type="text" name="istri" value="{{ old('istri', $dataJemaat->istri) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                    placeholder="Masukkan nama istri (jika ada)">
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Alamat -->
                    <div class="mb-8 border-t-2  border-gray-200 pt-8">
                        <div class="flex items-center mb-6">
                            <h3 class="text-xl font-semibold text-gray-800">Informasi Alamat</h3>
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Alamat Lengkap <span class="text-red-500">*</span>
                                </label>
                                <textarea name="alamat" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('alamat') border-red-300 @enderror"
                                    placeholder="Masukkan alamat lengkap ( Wajib )" required>{{ old('alamat', $dataJemaat->alamat) }}</textarea>
                                @error('alamat')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Warga Blok ( Wajib ) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="warga_blok"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('warga_blok') border-red-300 @enderror"
                                        required>
                                        <option value="">Pilih blok ( Wajib )</option>
                                        @foreach (['A', 'B', 'C', 'D', 'E'] as $blok)
                                            <option value="{{ $blok }}"
                                                {{ old('warga_blok', $dataJemaat->warga_blok) == $blok ? 'selected' : '' }}>
                                                Blok {{ $blok }}</option>
                                        @endforeach
                                    </select>
                                    @error('warga_blok')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nomor
                                    </label>
                                    <input type="text" name="nomor" value="{{ old('nomor', $dataJemaat->nomor) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                        placeholder="( kosongkan jika tidak ada )">
                                </div>
                            </div>
                        </div>
                        <div class="mb-8 border-t-2  border-gray-200 pt-8">
                            <div class="flex items-center mb-6">
                                <h3 class="text-xl font-semibold text-gray-800">Riwayat Baptisan</h3>
                            </div>
                            <div class="bg-blue-50 rounded-lg p-6 mb-6">
                                <h4 class="font-semibold text-blue-800 mb-4 flex items-center">
                                    Baptis Anak
                                </h4>
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Baptis</label>
                                        <input type="date" name="tanggal_baptis_anak"
                                            value="{{ old('tanggal_baptis_anak', $dataJemaat->tanggal_baptis_anak) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Baptis</label>
                                        <input type="text" name="tempat_baptis_anak"
                                            value="{{ old('tempat_baptis_anak', $dataJemaat->tempat_baptis_anak) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                            placeholder="Gereja/tempat baptis">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Dibaptis Oleh</label>
                                        <input type="text" name="anak_dibaptis_oleh"
                                            value="{{ old('anak_dibaptis_oleh', $dataJemaat->anak_dibaptis_oleh) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                            placeholder="Nama pendeta/pelayan">
                                    </div>
                                </div>
                            </div>

                            <!-- Baptis Sidi -->
                            <div class="bg-green-50 rounded-lg p-6 mb-6">
                                <h4 class="font-semibold text-green-800 mb-4 flex items-center">
                                    Baptis Sidi
                                </h4>
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Baptis</label>
                                        <input type="date" name="tanggal_baptis_sidi"
                                            value="{{ old('tanggal_baptis_sidi', $dataJemaat->tanggal_baptis_sidi) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Baptis</label>
                                        <input type="text" name="tempat_baptis_sidi"
                                            value="{{ old('tempat_baptis_sidi', $dataJemaat->tempat_baptis_sidi) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                            placeholder="Gereja/tempat baptis">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Dibaptis Oleh</label>
                                        <input type="text" name="sidi_dibaptis_oleh"
                                            value="{{ old('sidi_dibaptis_oleh', $dataJemaat->sidi_dibaptis_oleh) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                            placeholder="Nama pendeta/pelayan">
                                    </div>
                                </div>
                            </div>

                            <!-- Baptis Dewasa -->
                            <div class="bg-purple-50 rounded-lg p-6">
                                <h4 class="font-semibold text-purple-800 mb-4 flex items-center">
                                    Baptis Dewasa
                                </h4>
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Baptis</label>
                                        <input type="date" name="tanggal_baptis_dewasa"
                                            value="{{ old('tanggal_baptis_dewasa', $dataJemaat->tanggal_baptis_dewasa) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Baptis</label>
                                        <input type="text" name="tempat_baptis_dewasa"
                                            value="{{ old('tempat_baptis_dewasa', $dataJemaat->tempat_baptis_dewasa) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                            placeholder="Gereja/tempat baptis">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Dibaptis Oleh</label>
                                        <input type="text" name="dewasa_dibaptis_oleh"
                                            value="{{ old('dewasa_dibaptis_oleh', $dataJemaat->dewasa_dibaptis_oleh) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                            placeholder="Nama pendeta/pelayan">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Pemberkatan Nikah -->
                        <div class="mb-8 border-t-2  border-gray-200 pt-8">
                            <div class="flex items-center mb-6">

                                <h3 class="text-xl font-semibold text-gray-800">Pemberkatan Nikah</h3>
                            </div>

                            <div class="bg-pink-50 rounded-lg p-6">
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                                            Pemberkatan</label>
                                        <input type="date" name="tanggal_pemberkatan_nikah"
                                            value="{{ old('tanggal_pemberkatan_nikah', $dataJemaat->tanggal_pemberkatan_nikah) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tempat
                                            Pemberkatan</label>
                                        <input type="text" name="tempat_pemberkatan_nikah"
                                            value="{{ old('tempat_pemberkatan_nikah', $dataJemaat->tempat_pemberkatan_nikah) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                            placeholder="Gereja/tempat pemberkatan">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Diberkati Oleh</label>
                                        <input type="text" name="pemberkatan_oleh"
                                            value="{{ old('pemberkatan_oleh', $dataJemaat->pemberkatan_oleh) }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                            placeholder="Nama pendeta/pelayan">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 5: Surat Lulusan -->
                        <div class="mb-8 border-t-2  border-gray-200 pt-8">
                            <div class="flex items-center mb-6">

                                <h3 class="text-xl font-semibold text-gray-800">Surat Lulusan/Pindah</h3>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Dari Gereja</label>
                                    <input type="text" name="dari" value="{{ old('dari', $dataJemaat->dari) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                        placeholder="Nama gereja asal">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Ke Gereja</label>
                                    <input type="text" name="ke" value="{{ old('ke', $dataJemaat->ke) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                        placeholder="Nama gereja tujuan">
                                </div>
                            </div>
                        </div>

                        <!-- Section 6: Keterangan -->
                        <div class="mb-8 border-t pt-8">
                            <div class="flex items-center mb-6">

                                <h3 class="text-xl font-semibold text-gray-800">Keterangan Tambahan</h3>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                                <textarea name="keterangan" rows="4"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                    placeholder="Masukkan keterangan tambahan (opsional)">{{ old('keterangan', $dataJemaat->keterangan) }}</textarea>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="border-t pt-8">
                            <div
                                class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0 sm:space-x-4">
                                <a href="{{ url()->previous() }}"
                                    class="inline-flex items-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition duration-200 ease-in-out transform hover:scale-105 w-full sm:w-auto justify-center">
                                    <i class="fas fa-times mr-2"></i>
                                    Batal
                                </a>

                                <div class="flex space-x-3 w-full sm:w-auto">
                                    <button type="reset"
                                        class="inline-flex items-center px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition duration-200 ease-in-out transform hover:scale-105 flex-1 sm:flex-none justify-center"
                                        onclick="return confirm('Apakah Anda yakin ingin mereset semua perubahan?')">
                                        <i class="fas fa-undo mr-2"></i>
                                        Reset
                                    </button>

                                    <button type="submit"
                                        class="inline-flex items-center px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200 ease-in-out transform hover:scale-105 shadow-lg flex-1 sm:flex-none justify-center">
                                        <i class="fas fa-save mr-2"></i>
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </div>

                </form>
            </div>


        </div>


    </div>
@endsection
