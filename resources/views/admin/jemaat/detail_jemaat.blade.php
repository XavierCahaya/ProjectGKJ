@extends('main/adminlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">
        <div class="px-6 mx-auto max-w-6xl py-6">
            <div class="mb-6">
                <h1 class="text-3xl font-extrabold text-white text-shadow-lg text-shadow-black-400">Detail Data Jemaat</h1>
                <p class="text-lg text-white text-shadow-lg text-shadow-black-400 mt-1">Informasi lengkap anggota jemaat</p>
            </div>
            <div class="bg-white shadow-xl rounded-lg overflow-hidden">
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-blue-200 pb-2 mb-4">Data Pribadi
                            </h3>
                            <div class="space-y-3">
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Nama Lengkap:</span>
                                    <span class="text-gray-800 font-medium">{{ $dataJemaat->nama }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Nomor Induk:</span>
                                    <span class="text-gray-800 font-medium">{{ $dataJemaat->nomor_induk }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Kepala Keluarga:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->nama_kepala_keluarga }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Nama Ayah:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->ayah ?: '-' }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Nama Ibu:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->ibu ?: '-' }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Nama Suami:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->suami ?: '-' }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Nama Istri:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->istri ?: '-' }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Tanggal Lahir:</span>
                                    <span
                                        class="text-gray-800">{{ $dataJemaat->tanggal_lahir ? \Carbon\Carbon::parse($dataJemaat->tanggal_lahir)->format('d F Y') : '-' }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Jenis Kelamin:</span>
                                    <span class="text-gray-800">
                                        @if ($dataJemaat->jenis_kelamin == 'L')
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-mars mr-1"></i>Laki-laki
                                            </span>
                                        @elseif($dataJemaat->jenis_kelamin == 'P')
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-pink-100 text-pink-800">
                                                <i class="fas fa-venus mr-1"></i>Perempuan
                                            </span>
                                        @else
                                            {{ $dataJemaat->jenis_kelamin }}
                                        @endif
                                    </span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Status:</span>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        @if ($dataJemaat->status == 'Aktif') bg-green-100 text-green-800
                                        @elseif($dataJemaat->status == 'Tidak Aktif') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $dataJemaat->status }}
                                    </span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-48">Status Hidup:</span>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        @if ($dataJemaat->status_hidup == 'Hidup') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $dataJemaat->status_hidup }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-blue-200 pb-2 mb-4">
                                Alamat
                            </h3>
                            <div class="space-y-3">
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-32">Blok:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->warga_blok ?: '-' }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-medium text-gray-600 mb-1">Alamat Lengkap:</span>
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <p class="text-gray-800">{{ $dataJemaat->alamat ?: '-' }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-32">Lulusan Dari:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->dari ?: '-' }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-32">Lulusan Ke:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->ke ?: '-' }}</span>
                                </div>
                                <div class="flex flex-col sm:flex-row">
                                    <span class="font-medium text-gray-600 w-32">Nomor:</span>
                                    <span class="text-gray-800">{{ $dataJemaat->nomor ?: '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-blue-200 pb-2 mb-6">
                            Riwayat Baptisan
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-blue-50 rounded-lg p-4">
                                <h4 class="font-semibold text-blue-800 mb-3">Baptis Anak</h4>
                                <div class="space-y-2 text-sm">
                                    <div>
                                        <span class="text-gray-600">Tanggal:</span>
                                        <p class="font-medium">
                                            {{ $dataJemaat->tanggal_baptis_anak ? \Carbon\Carbon::parse($dataJemaat->tanggal_baptis_anak)->format('d F Y') : '-' }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Tempat:</span>
                                        <p class="font-medium">{{ $dataJemaat->tempat_baptis_anak ?: '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Dibaptis Oleh:</span>
                                        <p class="font-medium">{{ $dataJemaat->anak_dibaptis_oleh ?: '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4">
                                <h4 class="font-semibold text-green-800 mb-3">Baptis Sidi</h4>
                                <div class="space-y-2 text-sm">
                                    <div>
                                        <span class="text-gray-600">Tanggal:</span>
                                        <p class="font-medium">
                                            {{ $dataJemaat->tanggal_baptis_sidi ? \Carbon\Carbon::parse($dataJemaat->tanggal_baptis_sidi)->format('d F Y') : '-' }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Tempat:</span>
                                        <p class="font-medium">{{ $dataJemaat->tempat_baptis_sidi ?: '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Dibaptis Oleh:</span>
                                        <p class="font-medium">{{ $dataJemaat->sidi_dibaptis_oleh ?: '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-purple-50 rounded-lg p-4">
                                <h4 class="font-semibold text-purple-800 mb-3">Baptis Dewasa</h4>
                                <div class="space-y-2 text-sm">
                                    <div>
                                        <span class="text-gray-600">Tanggal:</span>
                                        <p class="font-medium">
                                            {{ $dataJemaat->tanggal_baptis_dewasa ? \Carbon\Carbon::parse($dataJemaat->tanggal_baptis_dewasa)->format('d F Y') : '-' }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Tempat:</span>
                                        <p class="font-medium">{{ $dataJemaat->tempat_baptis_dewasa ?: '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Dibaptis Oleh:</span>
                                        <p class="font-medium">{{ $dataJemaat->dewasa_dibaptis_oleh ?: '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-blue-200 pb-2 mb-4">
                            Pemberkatan Nikah
                        </h3>
                        <div class="bg-pink-50 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <span class="text-gray-600 text-sm">Tanggal Pemberkatan:</span>
                                    <p class="font-medium text-lg">
                                        {{ $dataJemaat->tanggal_pemberkatan_nikah ? \Carbon\Carbon::parse($dataJemaat->tanggal_pemberkatan_nikah)->format('d F Y') : '-' }}
                                    </p>
                                </div>
                                <div>
                                    <span class="text-gray-600 text-sm">Tempat:</span>
                                    <p class="font-medium">{{ $dataJemaat->tempat_pemberkatan_nikah ?: '-' }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <span class="text-gray-600 text-sm">Diberkati Oleh:</span>
                                    <p class="font-medium">{{ $dataJemaat->pemberkatan_oleh ?: '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($dataJemaat->keterangan)
                        <div class="mt-8">
                            <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-blue-200 pb-2 mb-4">
                                Keterangan
                            </h3>
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                                <p class="text-gray-700">{{ $dataJemaat->keterangan }}</p>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="bg-gray-50 px-6 py-4 border-t-2 border-gray-300">
                    <div
                        class="flex flex-col sm:flex-row justify-between items-center space-y-2 sm:space-y-0 sm:space-x-4">
                        <a href="{{ route('admin_jemaat') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition duration-200 ease-in-out transform hover:scale-105">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
