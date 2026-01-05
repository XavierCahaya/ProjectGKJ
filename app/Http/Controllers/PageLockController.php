<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
// Atau jika Anda menggunakan Model:
// use App\Models\DataJemaat;

class PageLockController extends Controller
{
    public function showLock()
    {
        // Jika sudah unlock, redirect ke halaman utama
        if (Session::has('page_unlocked')) {
            return redirect()->route('jemaat_inv');
        }

        return view('lock.page_lock');
    }

    public function unlock(Request $request)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        // Cek apakah password yang dimasukkan ada di nomor_induk tabel data_jemaat
        $isValidPassword = $this->checkPasswordFromDatabase($request->password);

        if ($isValidPassword) {
            // Set session untuk unlocking
            Session::put('page_unlocked', true);
            Session::put('unlocked_at', now());
            
            // Set cookies for unlocking (opsional)
            cookie()->queue(cookie('page_unlocked', true, 1));  // Cookie expired in 60 menit
            cookie()->queue(cookie('unlocked_at', now(), 1));   // Cookie expired in 60 menit

            return redirect()->route('jemaat_inv')->with('success', 'Halaman berhasil dibuka');
        }

        return back()->withErrors(['password' => 'Nomor induk tidak valid!']);
    }

    public function lock()
    {
        Session::forget('page_unlocked');
        Session::forget('unlocked_at');

        return redirect()->route('page.lock')->with('message', 'Halaman telah dikunci');
    }

    /**
     * Cek apakah password ada di nomor_induk tabel data_jemaat
     */
    private function checkPasswordFromDatabase($password)
    {
        // Menggunakan Query Builder
        $exists = DB::table('data_jemaat')
            ->where('nomor_induk', $password)
            ->exists();

        return $exists;

        // Alternatif menggunakan Model (jika Anda sudah membuat model DataJemaat):
        // return DataJemaat::where('nomor_induk', $password)->exists();
    }

    /**
     * Opsional: Method untuk mendapatkan info jemaat berdasarkan nomor induk
     */
    public function getJemaatInfo($nomorInduk)
    {
        return DB::table('data_jemaat')
            ->where('nomor_induk', $nomorInduk)
            ->first();

        // Atau dengan Model:
        // return DataJemaat::where('nomor_induk', $nomorInduk)->first();
    }

    /**
     * Opsional: Method untuk unlock dengan info tambahan
     */
    public function unlockWithJemaatInfo(Request $request)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        // Dapatkan info jemaat
        $jemaat = $this->getJemaatInfo($request->password);

        if ($jemaat) {
            // Set session dengan info jemaat
            Session::put('page_unlocked', true);
            Session::put('unlocked_at', now());
            Session::put('jemaat_info', [
                'nomor_induk' => $jemaat->nomor_induk,
                'nama' => $jemaat->nama,
                'nama_kepala_keluarga' => $jemaat->nama_kepala_keluarga
            ]);

            return redirect()->route('jemaat_inv')->with('success', 'Selamat datang, ' . $jemaat->nama);
        }

        return back()->withErrors(['password' => 'Nomor induk tidak ditemukan!']);
    }
}