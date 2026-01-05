<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;

class KunjunganController extends Controller
{
    public function createForm()
    {
        return view('jemaat.Pelayanan');
    }

    public function storeData(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string',
            'nomor' => 'required|string',
            'blok' => 'required|string',
            'alamat' => 'required|string',
            'tanggal_kunjungan' => 'required|date',
        ]);

        Kunjungan::create($validatedData);
        return redirect()->back()
        ->with('success_kunjungan', 'Formulir kunjungan berhasil dikirim. Majelis GKJ Semarang Timur akan meninjau terlebih dahulu terkait perkunjungan. Terima Kasih :).')
        ->with('form_kunjungan_submitted', true);
    }

    public function showData()
    {
        $dataKunjungan = Kunjungan::all();
        return view('admin.Adminevaluasi', compact('dataKunjungan'));
    }
    
public function cetakPerKunjungan($id)
{
    $kunjungan = Kunjungan::findOrFail($id);
    $pdf = Pdf::loadView('admin.single_kunjungan', compact('kunjungan'));

    $filename = 'formulir-kunjungan-' . $kunjungan->created_at->format('Ymd_His') . '.pdf';
    return $pdf->download($filename);
}

}
