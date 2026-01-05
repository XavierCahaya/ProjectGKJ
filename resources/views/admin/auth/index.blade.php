@extends('main/loginlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen flex justify-center items-center px-4">
        <div class="flex flex-col md:flex-row w-full max-w-6xl bg-white rounded-lg shadow-lg overflow-hidden">

            <!-- Bagian Kiri (Logo + Welcome) -->
            <div class="w-full md:w-1/2 flex flex-col justify-center items-center bg-blue-400 text-white p-10">
                <img src="{{ asset('image/LOGO1.png') }}" alt="Logo" class="h-32 md:h-48 mb-6">
                <h2 class="text-2xl md:text-3xl font-semibold text-center">Selamat Datang, Admin!</h2>
                <p class="mt-4 text-base md:text-lg text-center">Silahkan login untuk masuk ke dashboard admin.</p>
            </div>

            <!-- Bagian Kanan (Form Login) -->
            <div class="w-full md:w-1/2 p-10">
                @if (session('error'))
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form class="space-y-6" action="{{ route('login') }}" method="POST">
                    @csrf
                    <h5 class="text-xl md:text-2xl font-medium text-gray-900 text-center md:text-left">Login Admin</h5>

                    <div>
                        <label for="username" class="block mb-2 text-sm font-medium text-gray-900">Username</label>
                        <input type="text" name="username" id="username"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                               focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                            placeholder="name@company.com" required />
                    </div>

                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
                        <input type="password" name="password" id="password" placeholder="••••••••"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                               focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                            required />
                    </div>

                    <button type="submit"
                        class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none 
                           focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center transition">
                        Login to your account
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
