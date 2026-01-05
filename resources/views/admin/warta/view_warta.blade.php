@extends('main/adminlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
        <div class="px-10 mx-auto max-w-7xl">
            <br>
            <h1 class="text-center text-3xl font-extrabold text-white text-shadow-md text-shadow-black">Warta Gereja</h1>
            <div class="flex justify-between items-center mt-8 mb-3">
                <div class="flex gap-6">
                    <a href="{{ route('add_warta_kegiatan') }}"
                        class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
                        + Tambah Warta Kegiatan
                    </a>
                    <a href="{{ route('add_warta_terkini') }}"
                        class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
                        + Tambah Informasi Terkini
                    </a>
                </div>
                @if (session('success'))
                    <div class="h-10 bg-green-200 text-green-700 rounded p-3">
                        {{ session('success') }}
                    </div>
                @endif
            </div>

            <hr class="mt-8 mb-8 border-t-5 border-white shadow-lg shadow-black h-2">

            <h2 class="text-center text-xl font-extrabold text-white text-shadow-md text-shadow-black mb-4">Kegiatan Bulan
                Ini</h2>
            <div class="overflow-x-auto rounded-lg">
                <table class="min-w-full table-auto">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-4 py-2 text-center text-sm">Kegiatan</th>
                            <th class="px-4 py-2 text-center text-sm">Blok</th>
                            <th class="px-4 py-2 text-center text-sm">Tempat</th>
                            <th class="px-4 py-2 text-center text-sm">Tanggal</th>
                            <th class="px-4 py-2 text-center text-sm">Jam</th>
                            <th class="px-4 py-2 text-center text-sm">Dibuat Pada</th>
                            <th class="px-4 py-2 text-center text-sm"></th>
                            <th class="px-4 py-2 text-center text-sm">Aksi</th>
                            <th class="px-4 py-2 text-center text-sm"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($WartaKegiatan as $kegiatan)
                            <tr class="border-b border-white">
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">
                                    {{ $kegiatan->nama_kegiatan }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">{{ $kegiatan->blok }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">{{ $kegiatan->tempat }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">
                                    {{ \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">
                                    {{ \Carbon\Carbon::parse($kegiatan->jam)->format('H:i') }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">
                                    {{ \Carbon\Carbon::parse($kegiatan->created_at)->locale('id')->isoFormat('D MMMM YYYY, H:mm') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <a href="{{ route('warta_kegiatan_detail', ['id' => $kegiatan->id]) }}"
                                        class="bg-white text-black font-semibold py-1 px-4 rounded">
                                        Detail
                                    </a>
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <a href="{{ route('warta_kegiatan_edit', ['id' => $kegiatan->id]) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-4 rounded">
                                        Edit
                                    </a>
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg text-center">
                                    <form action="{{ route('warta_kegiatan_delete', $kegiatan->id) }}" method="POST"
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

            <hr class="my-8 mt-30 border-t-5 border-white shadow-lg shadow-black h-2">

            <h2 class="text-center text-xl font-extrabold text-white text-shadow-md text-shadow-black mb-4">Informasi
                Terkini</h2>
            <div class="overflow-x-auto rounded-lg">
                <table class="min-w-full table-auto">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-4 py-2 text-center text-sm">Informasi</th>
                            <th class="px-4 py-2 text-center text-sm">Nama</th>
                            <th class="px-4 py-2 text-center text-sm">Blok</th>
                            <th class="px-4 py-2 text-center text-sm">Tempat</th>
                            <th class="px-4 py-2 text-center text-sm">Tanggal</th>
                            <th class="px-4 py-2 text-center text-sm">Jam</th>
                            <th class="px-4 py-2 text-center text-sm">Dibuat Pada</th>
                            <th class="px-4 py-2 text-center text-sm"></th>
                            <th class="px-4 py-2 text-center text-sm">Aksi</th>
                            <th class="px-4 py-2 text-center text-sm"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($WartaTerkini as $terkini)
                            <tr class="border-b border-white">
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">
                                    {{ $terkini->nama_terkini }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">{{ $terkini->nama }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">{{ $terkini->blok }}</td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">{{ $terkini->tempat }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">
                                    {{ \Carbon\Carbon::parse($terkini->tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">
                                    {{ \Carbon\Carbon::parse($terkini->jam)->format('H:i') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-center text-white text-lg">
                                    {{ \Carbon\Carbon::parse($terkini->created_at)->locale('id')->isoFormat('D MMMM YYYY, H:mm') }}
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg">
                                    <a href="{{ route('warta_terkini_detail', ['id' => $terkini->id]) }}"
                                        class="bg-white text-black font-semibold py-1 px-4 rounded">
                                        Detail
                                    </a>
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg">
                                    <a href="{{ route('warta_terkini_edit', ['id' => $terkini->id]) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-4 rounded">
                                        Edit
                                    </a>
                                </td>
                                <td class="bg-blue-500 px-4 py-2 text-white text-lg">
                                    <form action="{{ route('warta_terkini_delete', $terkini->id) }}" method="POST"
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
        </div>
    </div>
@endsection
