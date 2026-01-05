@extends('main/adminlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-center mb-6">
                <div class="w-full max-w-2xl bg-blue-500 text-white rounded-lg shadow-md shadow-white p-6 text-center">
                    <h3 class="text-xl font-bold">Detail Informasi Terkini</h3>
                </div>
            </div>
            <div class="flex justify-center space-x-50">
                <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-2xl">
                    <div class="space-y-4">
                        <div>
                            <strong>Nama Kepala Keluarga:</strong> {{ $WartaTerkini->nama_terkini }}
                        </div>
                        <div>
                            <strong>Nama:</strong> {{ $WartaTerkini->nama }}
                        </div>
                        <div>
                            <strong>Blok:</strong> {{ $WartaTerkini->blok }}
                        </div>
                        <div>
                            <strong>Tempat:</strong> {{ $WartaTerkini->tempat }}
                        </div>
                        <div>
                            <strong>Alamat:</strong> {{ $WartaTerkini->alamat }}
                        </div>
                        <div>
                            <strong>Tanggal:</strong> {{ $WartaTerkini->tanggal }}
                        </div>
                        <div>
                            <strong>Jam:</strong> {{ $WartaTerkini->jam }}
                        </div>
                        <div>
                            <strong>Keterangan:</strong> {{ $WartaTerkini->keterangan }}
                        </div>
                    </div>
                    <div class="flex justify-between space-x-4 mt-4">
                        <a href="{{ route('admin_warta') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-1 px-4 rounded">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
