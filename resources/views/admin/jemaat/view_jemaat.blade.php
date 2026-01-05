@extends('main/adminlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pb-10">
        <div class="px-10 mx-auto max-w-7xl">
            <br>
            <h1 class="text-center text-3xl font-extrabold text-white text-shadow-md text-shadow-black">Data Jemaat Terdaftar
            </h1>
            <div class="flex justify-between items-center mt-8 mb-3">
                <div class="flex gap-6">
                    <a href="{{ route('add_jemaat') }}"
                        class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
                        + Tambah Data Jemaat
                    </a>
                </div>
                @if (session('success'))
                    <div class=" h-10 bg-green-200 text-green-700 p-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif
            </div>
            <hr class="mt-8 mb-8 border-t-5 border-white shadow-lg shadow-black h-2">
            <div class="mb-6 p-3 w-55 bg-white text-black rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <span class="font-semibold text-md">Total Jemaat:</span>
                <span class="ml-2 text-lg">{{ $dataJemaat->total() }}</span>
            </div>

            <form action="{{ route('admin_jemaat') }}" method="GET" class="flex justify-center mb-6">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama jemaat..."
                    class="px-4 py-2 w-1/2 rounded-l-lg border border-gray-300 bg-white shadow-sm focus:outline-none focus:ring focus:border-blue-400">

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700">Cari</button>
            </form>
            <div class="overflow-x-auto rounded-lg">
                <table class="min-w-full table-auto">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-4 py-2 text-center text-sm">Nama</th>
                            <th class="px-4 py-2 text-center text-sm">Blok</th>
                            <th class="px-4 py-2 text-center text-sm">Tanggal Lahir</th>
                            <th class="px-4 py-2 text-center text-sm">Dibuat Pada</th>
                            <th class="px-4 py-2 text-center text-sm">Diubah Pada</th>
                            <th class="px-4 py-2 text-center text-sm"></th>
                            <th class="px-4 py-2 text-center text-sm">Aksi</th>
                            <th class="px-4 py-2 text-center text-sm"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataJemaat as $jemaat)
                            <tr class="border-b border-white">
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">{{ $jemaat->nama }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">{{ $jemaat->warga_blok }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    {{ \Carbon\Carbon::parse($jemaat->tanggal_lahir)->locale('id')->isoFormat('D MMMM YYYY') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg text-center">
                                    {{ \Carbon\Carbon::parse($jemaat->created_at)->locale('id')->isoFormat('D MMMM YYYY, H:mm') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg text-center">
                                    {{ \Carbon\Carbon::parse($jemaat->updated_at)->locale('id')->isoFormat('D MMMM YYYY, H:mm') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <a href="{{ route('admin_jemaat_detail', ['id' => $jemaat->id]) }}"
                                        class="bg-white text-black font-semibold py-1 px-4 rounded">
                                        Detail
                                    </a>
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <a href="{{ route('admin_jemaat_edit', ['id' => $jemaat->id]) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-4 rounded">
                                        Edit
                                    </a>
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <form action="{{ route('admin_jemaat_delete', $jemaat->id) }}" method="POST"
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
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $dataJemaat->links() }}

        </div>
    </div>
@endsection
