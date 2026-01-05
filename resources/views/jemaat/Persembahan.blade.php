@extends('main/mainlayout')

@section('container')
<div class="mx-auto py-20 bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">
  <div class="max-w-screen-md mx-auto px-4 mt-8 mb-10 text-center">

    <h1 class="text-4xl font-extrabold text-white text-shadow-lg text-shadow-black mb-4">Persembahan</h1>
    <p class="text-lg text-white text-shadow-md text-shadow-black mb-6">
      Kami mengundang jemaat dan sahabat untuk turut mendukung pelayanan GKJ Semarang Timur melalui persembahan kasih.
      Persembahan dapat dilakukan melalui QRIS, transfer rekening, atau nanti melalui payment gateway.
    </p>


    <div class="p-6 bg-white dark:bg-white rounded-lg shadow-sm mb-6">
      <h2 class="text-2xl font-bold mb-2 text-gray-900 dark:text-black">Persembahan via QRIS</h2>
      <img src="{{ asset('image/qris.png')}}" alt="QRIS GKJ Semarang Timur" class="mx-auto mt-2 w-48 rounded">
      <p class="mt-2 text-gray-900 dark:text-black-200">Scan QR code ini untuk memberi persembahan secara digital dengan mudah.</p>
    </div>

  
    <div class="p-6 bg-white dark:bg-white rounded-lg shadow-sm mb-6">
      <h2 class="text-2xl font-bold mb-2 text-gray-900 dark:text-black">Rekening Gereja</h2>
      <p class="text-gray-900 dark:text-black-200">Bank ABC – 123 456 789</p>
      <p class="text-gray-900 dark:text-black-200">a.n. GKJ Semarang Timur</p>
    </div>

    <p class="text-base italic text-white text-shadow-md text-shadow-black text-center">"Karena Allah mengasihi orang yang memberi dengan sukacita." <br>— 2 Korintus 9:7</p>
  </div>
</div>
@endsection
