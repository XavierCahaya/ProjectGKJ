@extends('main/mainlayout')

@section('container')

    <div id="default-carousel" class="relative w-full" data-carousel="slide">
        <div class="relative h-55 overflow-hidden md:h-150 shadow-lg">
            <div class="block duration-700 ease-in-out" data-carousel-item>
                <img src="{{ asset('image/1.jpg') }}"
                    class="absolute block w-full h-full object-contain md:object-cover md:object-center" alt="...">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="{{ asset('image/sinden.jpg') }}"
                    class="absolute block w-full h-full object-contain md:object-cover md:object-top" alt="...">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="{{ asset('image/3.jpg') }}"
                    class="absolute block w-full h-full object-contain md:object-cover md:object-center" alt="...">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="{{ asset('image/majelis.jpg') }}"
                    class="absolute block w-full h-full object-contain md:object-cover md:object-top" alt="...">
            </div>
        </div>
    </div>

    <div class="mx-auto px-6 py-8 bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-white text-shadow-lg text-shadow-black mt-10 mb-4">
                Selamat Datang di Website GKJ Semarang Timur
            </h1>
        </div>
        <h2 class="text-center text-3xl font-serif mt-20 mb-6 text-white text-shadow-md text-shadow-black">JADWAL IBADAH
        </h2>
        <div class="flex flex-col md:flex-row justify-center gap-8 px-6 py-8">
            <a
                class="flex-1 max-w-sm p-8 bg-white text-center text-white rounded-2xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-xl">
                <h5 class="mb-3 text-2xl font-serif font-semibold text-black">Ibadah Pagi</h5>
                <p class="text-xl text-black">GKJ Semarang Timur</p>
                <p class="text-xl text-black">Jl. Raden Patah</p>
                <p class="text-xl text-black">Pukul 07.00 WIB</p>
            </a>
            <a
                class="flex-1 max-w-sm p-8 bg-white text-center text-white rounded-2xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-xl">
                <h5 class="mb-3 text-2xl font-serif font-semibold text-black">Ibadah Sore</h5>
                <p class="text-xl text-black">GKJ Semarang Timur</p>
                <p class="text-xl text-black">Jl. Raden Patah</p>
                <p class="text-xl text-black">Pukul 17.00 WIB</p>
            </a>
            <a
                class="flex-1 max-w-sm p-8 bg-white text-center text-white rounded-2xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-xl">
                <h5 class="mb-3 text-2xl font-serif font-semibold text-black">Ibadah Pepanthan</h5>
                <p class="text-xl text-black">Pepanthan Sawah Besar</p>
                <p class="text-xl text-black">Jl. Sawah Besar</p>
                <p class="text-xl text-black">Pukul 09.00 WIB</p>
            </a>
        </div>

        <h2 class="text-center text-3xl font-serif mt-12 mb-6 text-white text-shadow-md text-shadow-black">JADWAL
            KEGIATAN BULAN INI</h2>

        @if ($WartaKegiatan->isEmpty())
            <div class='text-center'>
                <br><br>
                <p class="text-lg font-serif text-white text-shadow-lg text-shadow-black-400">( Belum ada Kegiatan Aktif
                    Bulan Ini... )</p>
            </div>
        @else
            @php
                $total = count($WartaKegiatan);
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-4">
                @foreach ($WartaKegiatan as $index => $wartakegiatan)
                    <a
                        class="p-6 bg-white border border-gray-200 rounded-xl shadow hover:shadow-md transition duration-300 hover:-translate-y-1 text-left
        @if ($loop->iteration == 4 && $total == 4) lg:col-start-2
        @elseif($loop->iteration == 4 && $total == 5)
        lg:col-start-1
        @elseif($loop->iteration == 5 && $total == 5)
        lg:col-start-2 @endif">

                        <h5 class="mb-2 text-2xl font-serif font-semibold text-black text-center">
                            {{ $wartakegiatan->nama_kegiatan }}
                        </h5>

                        @if ($wartakegiatan->blok)
                            <p class="text-lg text-black">Blok : {{ $wartakegiatan->blok }}</p>
                        @endif

                        @if ($wartakegiatan->tempat)
                            <p class="text-lg text-black">Tempat : {{ $wartakegiatan->tempat }}</p>
                        @endif

                        @if ($wartakegiatan->alamat)
                            <p class="text-lg text-black">Alamat : {{ $wartakegiatan->alamat }}</p>
                        @endif

                        @if ($wartakegiatan->tanggal)
                            <p class="text-lg text-black">Tanggal :
                                {{ \Carbon\Carbon::parse($wartakegiatan->tanggal)->format('d-m-Y') }}</p>
                        @endif

                        @if ($wartakegiatan->jam)
                            <p class="text-lg text-black">Jam :
                                {{ \Carbon\Carbon::parse($wartakegiatan->jam)->format('H:i') }}
                                WIB</p>
                        @endif

                        @if ($wartakegiatan->keterangan)
                            <p class="text-lg text-black">Keterangan : {{ $wartakegiatan->keterangan }}</p>
                        @endif

                    </a>
                @endforeach
            </div>
        @endif

        <h2 class="text-center text-3xl font-serif mt-12 mb-6 text-white text-shadow-md text-shadow-black">INFORMASI
            TERKINI</h2>
        @if ($WartaTerkini->isEmpty())
            <div class='text-center'>
                <br><br>
                <p class="text-lg font-serif text-white text-shadow-lg text-shadow-black-400">( Tidak ada Informasi
                    Terkini... )</p>
            </div>
        @else
            @php
                $total = count($WartaTerkini);
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-4">
                @foreach ($WartaTerkini as $index => $wartaterkini)
                    <a
                        class="p-6 bg-white border border-gray-200 rounded-xl shadow hover:shadow-md transition duration-300 hover:-translate-y-1 text-left
        @if ($loop->iteration == 4 && $total == 4) lg:col-start-2
        @elseif($loop->iteration == 4 && $total == 5)
          lg:col-start-1
        @elseif($loop->iteration == 5 && $total == 5)
          lg:col-start-2 @endif">
                        <h5 class="mb-2 text-2xl font-serif font-semibold text-black text-center">
                            {{ $wartaterkini->nama_terkini }}
                        </h5>

                        @if ($wartaterkini->nama)
                            <p class="text-lg text-black">Nama : {{ $wartaterkini->nama }}</p>
                        @endif

                        @if ($wartaterkini->blok)
                            <p class="text-lg text-black">Blok : {{ $wartaterkini->blok }}</p>
                        @endif

                        @if ($wartaterkini->tempat)
                            <p class="text-lg text-black">Tempat : {{ $wartaterkini->tempat }}</p>
                        @endif

                        @if ($wartaterkini->alamat)
                            <p class="text-lg text-black">Alamat : {{ $wartaterkini->alamat }}</p>
                        @endif

                        @if ($wartakegiatan->tanggal)
                            <p class="text-lg text-black">Tanggal :
                                {{ \Carbon\Carbon::parse($wartakegiatan->tanggal)->format('d-m-Y') }}</p>
                        @endif

                        @if ($wartakegiatan->jam)
                            <p class="text-lg text-black">Jam :
                                {{ \Carbon\Carbon::parse($wartakegiatan->jam)->format('H:i') }}
                                WIB</p>
                        @endif

                        @if ($wartaterkini->keterangan)
                            <p class="text-lg text-black">Keterangan : {{ $wartaterkini->keterangan }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif

        <div class="mt-30">
            <div class="flex items-center justify-center mt-12 mb-6">
                <div class="flex-grow border-t-7 border-white shadow-lg shadow-black mr-4"></div>
                <h5 class="text-center text-3xl font-serif text-white text-shadow-md text-shadow-black">
                    Tentang GKJ Semarang Timur
                </h5>
                <div class="flex-grow border-t-7 border-white shadow-lg shadow-black ml-4"></div>
            </div>

            <h6 class="mt-20 text-2xl font-serif text-center text-white text-shadow-md text-shadow-black">Visi</h6>
            <hr class="mt-2 border-t-7 border-white shadow-lg shadow-black h-2 mx-auto w-1/3 mb-4">
            <div class="text-white mb-12 flex justify-center items-center">
                <div class="p-6 bg-white rounded-xl shadow-lg hover:scale-105 transform transition duration-300 sm:w-1/3">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-heart text-xl text-red-600"></i>
                        </div>
                        <p class="text-lg text-black">Pemberdayaan Jemaat di Era Tuntutan Kualitas Pelayanan</p>
                    </div>
                </div>
            </div>

            <div class="text-white mb-8">
                <h6 class="text-2xl font-serif text-center text-white text-shadow-md text-shadow-black">Misi</h6>
                <hr class="mt-2 border-t-7 border-white shadow-lg shadow-black h-2 mx-auto w-2/3 mb-4">
                <div class="flex flex-wrap justify-center gap-6">
                    <div
                        class="p-6 bg-white rounded-xl shadow-lg hover:scale-105 transform transition duration-300 w-full sm:w-1/3">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-lightbulb text-xl text-amber-400"></i>
                            </div>
                            <p class="text-lg text-black">Membangun Kesadaran Bagi Setiap Talenta Yang Dimiliki.</p>
                        </div>
                    </div>
                    <div
                        class="p-6 bg-white rounded-xl shadow-lg hover:scale-105 transform transition duration-300 w-full sm:w-1/3">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-users text-xl text-green-500 "></i>
                            </div>
                            <p class="text-lg text-black">Membangun Kebersamaan dan Koordinasi Yang Kuat.</p>
                        </div>
                    </div>
                    <div
                        class="p-6 bg-white rounded-xl shadow-lg hover:scale-105 transform transition duration-300 w-full sm:w-1/3">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-dove text-xl text-sky-600"></i>
                            </div>
                            <p class="text-lg text-black">Membangun Generasi Yang Militan dan Toleran.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
