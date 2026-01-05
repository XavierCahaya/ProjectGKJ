<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evaluasi;
use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;

class EvaluasiController extends Controller
{
    public function createForm()
    {
        return view('jemaat.Pelayanan');
    }

    public function storeData(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string',
            'isi_evaluasi' => 'required|string'
        ]);

        Evaluasi::create($validatedData);
        return redirect()->back()
        ->with('success_evaluasi', 'Evaluasi berhasil dikirim. Majelis GKJ Semarang Timur mengucapkan terima kasih atas evaluasi yang Bapak/Ibu berikan :).')
        ->with('form_evaluasi_submitted', true);
    }

    public function showData()
{
    $dataEvaluasi = Evaluasi::all();
    $dataKunjungan = Kunjungan::all();

    return view('admin.Adminevaluasi', compact('dataEvaluasi', 'dataKunjungan'));
}

    
public function cetakPerEvaluasi($id)
{
    $evaluasi = Evaluasi::findOrFail($id);
    $pdf = Pdf::loadView('admin.single_evaluasi', compact('evaluasi'));

    $filename = 'evaluasi-terbaru-' . $evaluasi->created_at->format('Ymd_His') . '.pdf';
    return $pdf->download($filename);
}
}
