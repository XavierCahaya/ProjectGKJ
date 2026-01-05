@extends('main/adminlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-5 pb-10">
        <h1 class="text-center text-3xl font-extrabold text-white text-shadow-md text-shadow-black">
            Data Inventaris Terdaftar
        </h1>
        <div class="my-5 max-w-7xl mx-auto">
            <div class="flex justify-start mb-4">
                <a href="{{ route('add_inventaris') }}"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded shadow-sm">
                    + Tambah Inventaris
                </a>
            </div>
            <hr class="mt-8 mb-8 border-t-5 border-white shadow-lg shadow-black h-2">
            <div class="mb-6 p-3 w-55 bg-white text-black rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <span class="font-semibold text-md">Total Inventaris:</span>
                <span class="ml-2 text-lg">{{ $dataInventaris->total() }}</span>
            </div>
            <form action="{{ route('admin_inv') }}" method="GET" class="flex justify-center mb-6">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
                    class="px-4 py-2 w-1/2 rounded-l-lg border border-gray-300 bg-white shadow-sm focus:outline-none focus:ring focus:border-blue-400">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700">Cari</button>
            </form>

            <div class="overflow-x-auto bg-white rounded-lg shadow-lg">
                <table class="w-full text-sm text-left border-collapse">
                    <thead class="bg-white text-black">
                        <tr>
                            <th class="px-4 py-3 text-center text-sm">No</th>
                            <th class="px-4 py-3 text-center text-sm">Nama Barang</th>
                            <th class="px-4 py-3 text-center text-sm">Nomor Barang</th>
                            <th class="px-4 py-3 text-center text-sm">Kepemilikan</th>
                            <th class="px-4 py-3 text-center text-sm">Jumlah</th>
                            <th class="px-4 py-2 text-center text-sm">Dibuat Pada</th>
                            <th class="px-4 py-2 text-center text-sm">Diubah Pada</th>
                            <th class="px-4 py-2 text-center text-sm"></th>
                            <th class="px-4 py-2 text-center text-sm">Aksi</th>
                            <th class="px-4 py-2 text-center text-sm"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataInventaris as $index => $inventaris)
                            <tr class="border-b border-white">
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    {{ $dataInventaris->firstItem() + $index }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    {{ $inventaris->nama_barang }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    {{ $inventaris->nomor_barang }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    {{ ucwords(str_replace('_', ' ', $inventaris->kepemilikan)) }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">{{ $inventaris->jumlah }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    {{ \Carbon\Carbon::parse($inventaris->created_at)->locale('id')->isoFormat('D MMMM YYYY, H:mm') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    {{ \Carbon\Carbon::parse($inventaris->updated_at)->locale('id')->isoFormat('D MMMM YYYY, H:mm') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <a href="{{ route('admin_inventaris_detail', ['id' => $inventaris->id]) }}"
                                        class="bg-white text-black font-semibold py-1 px-4 rounded">
                                        Detail
                                    </a>
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <a href="{{ route('admin.inventaris', ['id' => $inventaris->id]) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-4 rounded">
                                        Edit
                                    </a>
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <form action="{{ route('admin.inventaris.destroy', $inventaris->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-4 rounded">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-3 text-center text-gray-500">
                                    Tidak ada data inventaris.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $dataInventaris->links() }}
            </div>
        </div>
    </div>
@endsection
