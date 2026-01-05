@extends('main/mainlayout')

@section('container')
    <div class="mx-auto py-20 bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
        <div class="container mx-auto py-2">

            <form action="{{ route('jemaat_inv') }}" method="GET" class="flex justify-center mb-6">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau barang..."
                    class="px-4 py-2 w-1/2 rounded-l-lg border border-gray-300 bg-white shadow-sm focus:outline-none focus:ring focus:border-blue-400">

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700">Cari</button>
            </form>


            @if (request('search'))
                <div class="text-center mb-6">
                    <span class="bg-white text-blue-600 px-4 py-2 rounded-full font-medium">
                        Hasil pencarian untuk: "{{ request('search') }}"
                    </span>
                    <div class="mt-2">
                        <a href="{{ route('jemaat_inv') }}" class="text-white underline hover:text-gray-200 text-md">
                            ✕ Hapus pencarian
                        </a>
                    </div>
                </div>
            @endif

            @if (!request('search') || (request('search') && $dataJemaat->count() > 0))
                <div id="data-jemaat-section">
                    <h2 class="text-center text-3xl font-extrabold text-white text-shadow-lg text-shadow-black mb-6">
                        Data Jemaat
                    </h2>

                    <div class="flex justify-center">
                        <div class="overflow-x-auto w-full max-w-5xl">
                            <table class="min-w-full table-auto border-collapse border border-gray-200 mx-auto">
                                <thead class="bg-white">
                                    <tr>
                                        <th class="px-4 py-2 text-sm text-gray-700 text-center">Nama</th>
                                        <th class="px-4 py-2 text-sm text-gray-700 text-center">Blok</th>
                                        <th class="px-4 py-2 text-sm text-gray-700 text-center">Tanggal Lahir</th>
                                        <th class="px-4 py-2 text-sm text-gray-700 text-center">Alamat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($dataJemaat as $jemaat)
                                        <tr class="border-b border-white">
                                            <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                                {{ $jemaat->nama }}</td>
                                            <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                                {{ $jemaat->warga_blok }}</td>
                                            <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                                {{ $jemaat->tanggal_lahir }}</td>
                                            <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                                {{ $jemaat->alamat }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-white">Tidak ada data jemaat
                                                ditemukan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $dataJemaat->appends(['search' => request('search')])->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (!request('search') || (request('search') && $dataInventaris->count() > 0))
                <div id="data-inventaris-section">
                    <h2
                        class="text-center text-3xl font-extrabold text-white text-shadow-lg text-shadow-black {{ !request('search') || (request('search') && $dataJemaat->count() > 0) ? 'mt-10 mb-6' : 'mb-6' }}">
                        Data Inventaris
                    </h2>

                    <div class="flex justify-center">
                        <div class="overflow-x-auto w-full max-w-5xl">
                            <table class="min-w-full table-auto border-collapse border border-gray-200 mx-auto">
                                <thead class="bg-white">
                                    <tr>
                                        <th class="px-4 py-2 text-sm text-gray-700 text-center">Nama Barang</th>
                                        <th class="px-4 py-2 text-sm text-gray-700 text-center">Nomor Barang</th>
                                        <th class="px-4 py-2 text-sm text-gray-700 text-center">Kepemilikan</th>
                                        <th class="px-4 py-2 text-sm text-gray-700 text-center">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($dataInventaris as $item)
                                        <tr class="border-b border-white">
                                            <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                                {{ $item->nama_barang }}</td>
                                            <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                                {{ $item->nomor_barang }}</td>
                                            <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                                {{ ucwords(str_replace('_', ' ', $item->kepemilikan)) }}</td>
                                            <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                                {{ $item->jumlah }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-white">Tidak ada data inventaris
                                                ditemukan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $dataInventaris->appends(['search' => request('search')])->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection
