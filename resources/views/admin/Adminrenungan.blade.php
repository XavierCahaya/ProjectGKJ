@extends('main/adminlayout')

@section('container')

    <div class="bg-gradient-to-t from-blue-500 via-sky-200 to-blue-500 min-h-screen pt-7">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-center text-3xl font-extrabold text-white text-shadow-md text-shadow-black">Input Renungan</h2> <br>
            <form action="{{ route('admin_renungan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(session('success'))
                    <div class="bg-green-200 text-green-700 p-4 rounded-md mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="bg-white shadow-lg rounded-lg p-6 mt-8">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="judul_renungan" class="block text-sm font-medium text-gray-700">Judul Renungan</label>
                            <input type="text" id="judul_renungan" name="judul_renungan" class="w-full p-2 border border-gray-300 rounded-md" placeholder="Masukan judul renungan ( Wajib )" required>
                        </div>
                        <div>
                            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi Renungan</label>
                            <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full p-2 border border-gray-300 rounded-md"></textarea>
                        </div>
                        <div>
                            <label for="file" class="block text-sm font-medium text-gray-700">Pilih Dokumen</label>
                            <input type="file" id="file" name="file" accept=".pdf,.docx,.pptx,.jpg,.jpeg,.png,.txt" class="w-full p-2 border border-gray-300 rounded-md" required>
                        </div>
                        <div class="flex justify-end mt-4">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
                                Simpan Renungan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
