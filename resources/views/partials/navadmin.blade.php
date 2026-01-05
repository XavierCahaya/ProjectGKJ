<nav class="bg-blue-500 p-4">
    <div class="flex justify-between items-center">

        <!-- Logo -->
        <div class="w-40">
            <a href="{{ route('admin_warta') }}">
                <img src="{{ asset('image/LOGO1.png')}}" class="h-16 rounded-xl shadow-sm shadow-white" />
            </a>    
        </div>

        <!-- Hamburger Button (Mobile) -->
        <button id="menu-btn" class="md:hidden text-white focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Menu Desktop -->
        <ul class="hidden md:flex border-b-2 border-white p-3 flex-row font-medium space-x-8 text-sm"
            style="font-family: 'Roboto', sans-serif;">
            <li><a href="{{ route('admin_warta') }}" class="text-white hover:text-sky-500 transition">Warta Gereja</a></li>
            <li><a href="{{ route('admin_jemaat') }}" class="text-white hover:text-sky-500 transition">Data Jemaat</a></li>
            <li><a href="{{ route('admin_kematian') }}" class="text-white hover:text-sky-500 transition">Data Kematian</a></li>
            <li><a href="{{ route('admin_inv') }}" class="text-white hover:text-sky-500 transition">Data Inventaris</a></li>
            <li><a href="{{ route('admin_renungan') }}" class="text-white hover:text-sky-500 transition">Data Renungan</a></li>
            <li><a href="{{ route('admin_evaluasi') }}" class="text-white hover:text-sky-500 transition">Evaluasi & Kunjungan</a></li>
        </ul>

        <!-- Logout Desktop -->
        <div class="hidden md:flex flex-col items-center">
            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button type="submit" class="flex flex-col items-center text-white">
                    <img src="{{ asset('image/logout.png') }}" class="h-10 mb-1">
                    <span class="text-sm hover:text-sky-600 transition">Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div id="mobile-menu" class="hidden md:hidden mt-4 rounded-lg p-4 space-y-2">
        <a href="{{ route('admin_warta') }}" class="block text-white hover:text-sky-300">Warta Gereja</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black ">
        <a href="{{ route('admin_jemaat') }}" class="block text-white hover:text-sky-300">Data Jemaat</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black ">
        <a href="{{ route('admin_kematian') }}" class="block text-white hover:text-sky-300">Data Kematian</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black ">
        <a href="{{ route('admin_inv') }}" class="block text-white hover:text-sky-300">Data Inventaris</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black ">
        <a href="{{ route('admin_renungan') }}" class="block text-white hover:text-sky-300">Data Renungan</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black ">
        <a href="{{ route('admin_evaluasi') }}" class="block text-white hover:text-sky-300">Evaluasi & Kunjungan</a>
        <hr class="w-full h-[2px] bg-white shadow-lg shadow-black ">

        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center space-x-2 text-white hover:text-sky-300">
                <img src="{{ asset('image/logout.png') }}" class="h-8">
                <span>Logout</span>
            </button>
        </form>
    </div>
</nav>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>
