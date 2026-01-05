@extends('main/mainlayout')
@section('container')
    <div class="mx-auto px-6 py-10 bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
        <div class="max-w-screen-xl mx-auto px-4 mt-8 flex flex-col md:flex-row gap-6">

            <div class="relative md:w-[50%] flex justify-center items-stretch">
                <img src="{{ asset('image/pelayanan.png') }}"
                    class="w-full h-[600px] md:h-full object-cover rounded-lg shadow">
                <div class="absolute inset-0 bg-gradient-to-t from-white/50 via-transparent to-transparent rounded-lg"></div>
            </div>


            <div class="flex-1 space-y-6">

                <div
                    class="flex flex-col md:flex-row items-center p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                    <img src="{{ asset('image/evaluasi.png') }}" alt="Evaluasi"
                        class="w-full md:w-48 h-60 object-cover rounded-lg mb-4 md:mb-0 md:mr-6">
                    <div class="flex-1">
                        <p class="text-gray-800 dark:text-gray-700 text-lg text-justify">
                            Kami mengundang seluruh jemaat untuk memberikan masukan, kesan, maupun saran melalui formulir
                            evaluasi berikut.
                            Suara dan pendapat Anda sangat berarti untuk membangun pelayanan yang lebih baik ke depannya.
                        </p>
                        <p class="text-gray-800 dark:text-gray-700 text-lg text-justify italic mt-3">
                            klik tombol biru dibawah untuk mengisi form.
                        </p>
                        <div class="mt-2 text-center md:text-center">
                            <a href="{{ route('form_evaluasi') }}"
                                class="inline-block px-6 py-3 bg-blue-600 text-white text-lg font-semibold rounded-md shadow hover:bg-blue-700 transition duration-300">
                                Evaluasi
                            </a>
                        </div>
                    </div>
                </div>


                <div
                    class="flex flex-col md:flex-row items-center p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                    <img src="{{ asset('image/kunjungan.png') }}" alt="Kunjungan Doa"
                        class="w-full md:w-48 h-60 object-cover rounded-lg mb-4 md:mb-0 md:mr-6">
                    <div class="flex-1">
                        <p class="text-gray-800 dark:text-gray-700 text-lg text-justify">
                            Kami memahami bahwa setiap jemaat memiliki pergumulan dan kebutuhan doa. Melalui pelayanan
                            Kunjungan
                            Doa, kami rindu hadir untuk mendampingi, mendoakan, dan menguatkan.
                            Jangan ragu untuk membagikan permohonan doa Anda. Mari bersama-sama bersandar pada kasih Tuhan
                            yang
                            memberi penghiburan dan pengharapan.
                        </p>
                        <p class="text-gray-800 dark:text-gray-700 text-lg text-justify italic mt-3">
                            klik tombol biru dibawah untuk mengisi form.
                        </p>
                        <div class="mt-2 text-center md:text-center">
                            <a href="{{ route('form_kunjungan') }}"
                                class="inline-block px-6 py-3 bg-blue-600 text-white text-lg font-semibold rounded-md shadow hover:bg-blue-700 transition duration-300">
                                Kunjungan
                            </a>
                        </div>
                    </div>
                </div>


                <div
                    class="flex flex-col md:flex-row items-center p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                    <img src="{{ asset('image/renungan.png') }}" alt="Renungan"
                        class="w-full md:w-48 h-60 object-cover rounded-lg mb-4 md:mb-0 md:mr-6">
                    <div class="flex-1">
                        <p class="text-gray-800 dark:text-gray-700 text-lg text-justify">
                            Temukan kedamaian dan penguatan iman melalui renungan mingguan dan materi khotbah mingguan.
                            Renungan ini tersedia dalam bentuk file dan tautan video youtube, membantu kita semua untuk
                            merenungkan firman Tuhan kapan saja.
                        </p>
                        <p class="text-gray-800 dark:text-gray-700 text-lg text-justify italic mt-3">
                            klik tombol biru dibawah untuk membuka dokumen.
                        </p>
                        <div class="mt-2 text-center md:text-center">
                            <a href="{{ route('renungan') }}"
                                class="inline-block px-6 py-3 bg-blue-600 text-white text-lg font-semibold rounded-md shadow hover:bg-blue-700 transition duration-300">
                                Renungan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
