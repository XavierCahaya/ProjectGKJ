<nav class="bg-blue-500 p-4">
    <div class="flex justify-between items-center">

        <div class="w-40">
            <a href="{{ route('beranda') }}">
                <img src="{{ asset('image/LOGO1.png') }}" class="h-16 rounded-xl shadow-sm shadow-white" />
            </a>
        </div>
        <button id="menu-btn" class="md:hidden text-white focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <ul class="hidden md:flex border-b-2 border-white p-3 flex-row font-medium space-x-8 text-sm"
            style="font-family: 'Roboto', sans-serif;">
            <li><a href="{{ route('beranda') }}" class="text-white hover:text-sky-500 transition">Beranda</a></li>
            <li><a href="{{ route('pelayanan') }}" class="text-white hover:text-sky-500 transition">Pelayanan</a></li>
            <li><a href="{{ route('kegiatan') }}" class="text-white hover:text-sky-500 transition">Kegiatan</a></li>
            <li><a href="{{ route('persembahan') }}" class="text-white hover:text-sky-500 transition">Persembahan</a>
            </li>
            <li><a href="{{ route('jemaat_inv') }}" class="text-white hover:text-sky-500 transition">Jemaat &
                    Inventaris</a></li>
            <li><a href="{{ route('kontak') }}" class="text-white hover:text-sky-500 transition">Kontak</a></li>
        </ul>
        <div class="hidden md:flex flex-col items-center">
            <a href="{{ route('auth.login') }}">
                <img src="{{ asset('image/login.png') }}" class="h-10 mb-1">
            </a>
            <a href="{{ route('auth.login') }}" class="text-sm text-white hover:text-sky-600 transition">Login
                Admin</a>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden mt-4 rounded-lg p-4 space-y-2">
        <a href="{{ route('beranda') }}" class="block text-white hover:text-sky-300">Beranda</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black ">
        <a href="{{ route('pelayanan') }}" class="block text-white hover:text-sky-300">Pelayanan</a>
        <hr class="w-full h-[3px] bg-white shadow-lg shadow-black ">
        <a href="{{ route('kegiatan') }}" class="block text-white hover:text-sky-300">Kegiatan</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black">
        <a href="{{ route('persembahan') }}" class="block text-white hover:text-sky-300">Persembahan</a>
        <hr class="w-full h-[2.5px] bg-white shadow-lg shadow-black">
        <a href="{{ route('jemaat_inv') }}" class="block text-white hover:text-sky-300">Jemaat & Inventaris</a>
        <hr class="w-full h-[2.5px] bg-white shadow-lg shadow-black">
        <a href="{{ route('kontak') }}" class="block text-white hover:text-sky-300">Kontak</a>
        <hr class="w-full h-[2.5px] bg-white shadow-lg shadow-black">
        <a href="{{ route('auth.login') }}" class="block text-white hover:text-sky-300">Login Admin</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black">
    </div>
</nav>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>
