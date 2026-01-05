@extends('main/mainlayout')

@section('container')
<div class="mx-auto px-6 py-10 bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
  <div class="max-w-screen-md mx-auto px-4 mt-8 mb-10 text-center">

    <h1 class="mb-4 text-4xl font-extrabold text-white text-shadow-lg text-shadow-black">Kontak Kami</h1>
    <p class="text-lg text-white text-shadow-md text-shadow-black mb-6">
      Jika Anda membutuhkan informasi lebih lanjut atau ingin menghubungi kami, berikut adalah detail kontak dan lokasi gereja.
    </p>

    <div class="mb-6">
      <img src="{{ asset('image/gereja.jpg') }}" alt="Gereja GKJ Semarang Timur" class="mx-auto mt-2 w-full max-w-2xl rounded-lg shadow-md">
    </div>

    <div class="p-6 bg-white rounded-lg shadow-sm mb-6">
      <h2 class="text-2xl font-bold mb-2 text-gray-900 dark:text-black">Jam Operasional</h2>
      <p class="text-gray-900 dark:text-black-200">
        Senin - Jumat: 08:00 - 14:00 Wib<br>
        Sabtu: 08:00 - 12:00 Wib <br>
        Minggu: 07:00 - 08:00 dan 17:00 - 18:00 Wib
      </p>
    </div>

    <div class="p-6 bg-white rounded-lg shadow-sm mb-6">
      <h2 class="text-2xl font-bold mb-2 text-gray-900 dark:text-black">GKJ Semarang Timur</h2>
      <p class="text-gray-900 dark:text-black-200">Jl. Raden Patah No.180, Rejomulyo, Semarang Timur, Kota Semarang</p>
      <a href="https://www.google.com/maps?q=Jl.+Raden+Patah+No.180,+Rejomulyo,+Semarang+Timur,+Kota+Semarang" target="_blank" class="text-blue-600 dark:text-blue-400">Lihat di Google Maps</a>
    </div>

    <div class="p-6 bg-white rounded-lg shadow-sm mb-6">
      <h2 class="text-2xl font-bold mb-2 text-gray-900 dark:text-black">GKJ Semarang Timur Pepanthan</h2>
      <p class="text-gray-900 dark:text-black-200">Jl. Batursari II No.45, Sawah Besar, Gayamsari, Kota Semarang</p>
      <a href="https://www.google.com/maps?q=Jl.+Batursari+II+No.45,+Sawah+Besar,+Gayamsari,+Kota+Semarang" target="_blank" class="text-blue-600 dark:text-blue-400">Lihat di Google Maps</a>
    </div>
  
    <div class="p-6 bg-white rounded-lg shadow-sm mb-6">
      <h2 class="text-2xl font-bold mb-2 text-gray-900 dark:text-black">Kontak TU Gereja</h2>
      <p class="text-gray-900 dark:text-black-200">
        Email: <a href="mailto:contact@gkj-semantangtimur.org" class="text-blue-600 dark:text-blue-400">contact@gkj-semantangtimur.org</a><br>
        Telepon: +62 123 456 789
      </p>
    </div>
  </div>
</div>
@endsection
