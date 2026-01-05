@extends('main/adminlayout')

@section('container')

    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-16">
        <br>
        <div class="flex justify-center items-center">
            <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-2xl">
                <h2 class="text-center text-2xl font-bold mb-4">Detail Data Inventaris</h2>

                <!-- Success Alert -->
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-bl">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Data Display -->
                <div class="space-y-4">
                    <div>
                        <label class="block font-medium">Nama Barang</label>
                        <p class="text-gray-800">{{ $dataInventaris->nama_barang }}</p>
                    </div>

                    <div>
                        <label class="block font-medium">Nomor Barang</label>
                        <p class="text-gray-800">{{ $dataInventaris->nomor_barang }}</p>
                    </div>

                    <div>
                        <label class="block font-medium">Kepemilikan</label>
                        <p class="text-gray-800">
                            @if ($dataInventaris->kepemilikan == 'komisi_rumah_tangga')
                                Komisi Rumah Tangga
                            @elseif ($dataInventaris->kepemilikan == 'komisi_anak')
                                Komisi Anak
                            @elseif ($dataInventaris->kepemilikan == 'komisi_multimedia')
                                Komisi Multimedia
                            @elseif ($dataInventaris->kepemilikan == 'komisi_seni_budaya')
                                Komisi Seni Budaya
                            @elseif ($dataInventaris->kepemilikan == 'komisi_pralenan')
                                Komisi Pralenan
                            @else
                                Tidak diketahui
                            @endif
                        </p>
                    </div>

                    <div>
                        <label class="block font-medium">Jumlah</label>
                        <p class="text-gray-800">{{ $dataInventaris->jumlah }}</p>
                    </div>
                    <div class="flex justify-between mt-6">
                        <a href="{{ route('admin_inv') }}" class="w-full bg-gray-500 text-white py-2 rounded text-center hover:bg-gray-600 transition">
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
