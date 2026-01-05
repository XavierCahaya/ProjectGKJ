@extends('main/mainlayout')

@section('container')
<div class="mx-auto px-6 py-10 bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen">

<div class="max-w-screen-xl mx-auto px-4 mt-5 space-y-8">
  <div class="flex flex-col md:flex-row items-center border-b border-white pb-4 w-full max-w-screen-xl mx-auto px-4 mt-8 mb-6">
    <div class="flex-1 text-center">
    <p class="text-lg text-white text-shadow-md text-shadow-black text-justify md:text-center">
      Melalui berbagai kegiatan rohani dan pelayanan, kami mengajak seluruh jemaat dan sahabat untuk bersama-sama bertumbuh dalam iman, mempererat persaudaraan, dan menjadi berkat bagi sesama. Setiap kegiatan di sini terbuka bagi siapa saja yang rindu melayani dan belajar. Ikutilah kegiatan kami di bawah ini, mari melayani dan bertumbuh bersama dalam kasih Kristus!
    </p>
    <br>
    <p class="text-base italic text-white text-shadow-md text-shadow-black text-center">
    “Karena itu, saudara-saudaraku yang kekasih, berdirilah teguh, jangan goyah, dan giatlah selalu dalam pekerjaan Tuhan! Sebab kamu tahu bahwa dalam persekutuan dengan Tuhan jerih payahmu tidak sia-sia.” <br>— 1 Korintus 15:58
    </p>
  </div>
</div>
<br>

  <div class="flex flex-col md:flex-row items-center border-b border-white pb-4 w-full">
  <img class="object-cover w-full md:w-80 h-100 md:h-auto rounded-lg" src="{{ asset('image/4.jpg')}}">
  <div class="flex-1 md:ml-6 mt-4 md:mt-0 flex flex-col justify-between">
    <div>
      <h5 class="mb-2 text-3xl font-extrabold text-white text-shadow-lg text-shadow-black">
        Persekutuan Remaja/Pemuda
      </h5>
      <p class="text-lg text-justify text-white text-shadow-md text-shadow-black">
        "Kami mengundang kamu untuk bergabung bersama Persekutuan Remaja dan Pemuda setiap Sabtu sore! Di sini kita belajar firman Tuhan, berbagi cerita, mempererat persahabatan, dan mengisi akhir pekan dengan kegiatan positif yang membangun iman dan karakter. Yuk, jadi bagian dari keluarga muda yang penuh semangat dan sukacita ini!"
      </p>
    </div>
    <br><br>
    <div class="mt-4 self-end">
      <p class="text-lg italic text-white text-shadow-lg text-shadow-black">Muda, beriman, dan penuh sukacita!</p>
    </div>
  </div>
</div>

<div class="flex flex-col md:flex-row-reverse items-center border-b border-white pb-4 w-full">
  <img class="object-cover w-full md:w-80 h-100 md:h-auto rounded-lg" src="{{ asset('image/4.jpg')}}">
  <div class="flex-1 md:mr-6 mt-4 md:mt-0 flex flex-col justify-between">
    <div>
      <h5 class="mb-2 text-3xl font-extrabold text-white text-shadow-lg text-shadow-black">
        Paduan Suara Sinden Kasuksman
      </h5>
      <p class="text-lg text-justify text-white text-shadow-md text-shadow-black">
        "Suka bernyanyi? Atau ingin melayani Tuhan melalui talenta suara? Yuk, bergabung dengan Paduan Suara Sinden Kasuksman! Bersama-sama kita berlatih, mempersiapkan pujian, dan mempersembahkan yang terbaik untuk ibadah Minggu. Selain latihan vokal, kita juga mempererat kebersamaan dan belajar saling mendukung dalam pelayanan."
      </p>
    </div>
    <br><br>
    <div class="mt-4 self-end">
      <p class="text-lg italic text-white text-shadow-lg text-shadow-black">Nyanyian hati untuk memuliakan Tuhan</p>
    </div>
  </div>
</div>

<div class="flex flex-col md:flex-row items-center border-b border-white pb-4 w-full">
  <img class="object-cover w-full md:w-80 h-100 md:h-auto rounded-lg" src="{{ asset('image/4.jpg')}}">
  <div class="flex-1 md:ml-6 mt-4 md:mt-0 flex flex-col justify-between">
    <div>
      <h5 class="mb-2 text-3xl font-extrabold text-white text-shadow-lg text-shadow-black">Persekutuan Diakonia</h5>
      <p class="text-lg text-justify text-white text-shadow-md text-shadow-black">
        "Mari kita melayani bersama dalam kasih! Persekutuan Diakonia mengajak setiap jemaat untuk terlibat dalam kegiatan bakti sosial, pelayanan bagi mereka yang membutuhkan, dan aksi nyata berbagi kasih kepada sesama. Bersama kita belajar menjadi saluran berkat, menyalurkan perhatian dan kepedulian, serta menghadirkan kasih Tuhan dalam kehidupan sehari-hari."
      </p>
    </div>
    <br><br>
    <div class="mt-4 self-end">
      <p class="text-lg italic text-white text-shadow-lg text-shadow-black">Berbagi kasih, melayani sesama</p>
    </div>
  </div>
</div>

<div class="flex flex-col md:flex-row-reverse items-center  pb-4 w-full mb-5">
  <img class="object-cover w-full md:w-80 h-100 md:h-auto rounded-lg" src="{{ asset('image/4.jpg')}}">
  <div class="flex-1 md:mr-6 mt-4 md:mt-0 flex flex-col justify-between">
    <div>
      <h5 class="mb-2 text-3xl font-extrabold text-white text-shadow-lg text-shadow-black">Pelatihan Musik/Band</h5>
      <p class="text-lg text-justify text-white text-shadow-md text-shadow-black">
        "Punya bakat bermain musik atau ingin belajar lebih dalam? Pelatihan Musik/Band membuka kesempatan untuk berlatih bersama, saling mengasah kemampuan, dan mempersiapkan pujian bagi ibadah. Tak hanya soal teknik, tetapi juga belajar melayani dengan hati. Yuk, gabung dan jadikan musik sebagai sarana memuliakan Tuhan!"
      </p>
    </div>
    <br><br>
    <div class="mt-4 self-end">
      <p class="text-lg italic text-white text-shadow-lg text-shadow-black">Memuji Tuhan dengan nada dan irama</p>
    </div>
  </div>
</div>

</div>

@endsection
