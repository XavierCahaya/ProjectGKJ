@extends('main/adminlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-center mb-6">
                <div class="w-full max-w-2xl bg-blue-500 text-white rounded-lg shadow-md shadow-white p-6 text-center">
                    <h3 class="text-xl font-bold">Detail Kegiatan Bulanan</h3>
                </div>
            </div>
            <div class="flex justify-center space-x-50">
                <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-2xl">
                    <div class="space-y-4">

                        <div>
                            <strong>Nama Kegiatan :</strong> {{ $WartaKegiatan->nama_kegiatan }}
                        </div>
                        <div>
                            <strong>Blok :</strong> {{ $WartaKegiatan->blok }}
                        </div>
                        <div>
                            <strong>Tempat :</strong> {{ $WartaKegiatan->tempat }}
                        </div>
                        <div>
                            <strong>Alamat :</strong> {{ $WartaKegiatan->alamat }}
                        </div>
                        <div>
                            <strong>Tanggal :</strong>
                            {{ \Carbon\Carbon::parse($WartaKegiatan->tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                        </div>
                        <div>
                            <strong>Jam :</strong> {{ \Carbon\Carbon::parse($WartaKegiatan->jam)->format('H:i') }}
                        </div>
                        <div>
                            <strong>Keterangan :</strong> {{ $WartaKegiatan->keterangan}}
                        </div>
                        <div>
                            <strong>Dibuat pada :</strong> {{ \Carbon\Carbon::parse($WartaKegiatan->created_at)->locale('id')->isoFormat('D MMMM YYYY, H:mm') }}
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
