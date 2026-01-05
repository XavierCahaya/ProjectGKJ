@extends('main/mainlayout')

@section('container')
    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-20">
        <div class="min-h-screen flex items-center justify-center px-4">
            <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md text-center">
                <div class="mb-6">
                    <div class="mx-auto w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>

                <h1 class="text-2xl font-bold text-gray-800 mb-2">Halaman Terkunci</h1>
                <p class="text-gray-600 mb-6">Masukkan password untuk mengakses halaman ini!</p>
                <p class="text-gray-600 mb-6">Password : nomor induk Bapak/Ibu jemaat yang tertera pada amplop persembahan
                    bulanan.</p>

                @if (session('message'))
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                        {{ session('message') }}
                    </div>
                @endif

                @if ($errors->has('password'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <div class="flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            {{ $errors->first('password') }}
                        </div>
                    </div>
                @endif

                <form action="{{ route('page.unlock') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <input type="password" name="password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-center text-lg"
                            placeholder="nomor induk" required autofocus>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                        Buka Kunci
                    </button>
                </form>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const passwordInput = document.querySelector('input[name="password"]');
                if (passwordInput) {
                    passwordInput.focus();
                }
            });
            document.querySelector('input[name="password"]').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.closest('form').submit();
                }
            });
        </script>
    </div>
@endsection
