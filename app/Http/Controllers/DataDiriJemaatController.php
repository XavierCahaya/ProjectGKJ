<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataJemaat;
use App\Models\DataInv;

class DataDiriJemaatController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.password')->only(['showData']);
    }

    public function index(Request $request)
    {
        $keyword = $request->input('search');
        $dataJemaat = DataJemaat::when($keyword, function ($query) use ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%")
                ->orWhere('nama_kepala_keluarga', 'like', "%{$keyword}%")
                ->orWhere('warga_blok', 'like', "%{$keyword}%");
        })->paginate(10);
        return view('admin.jemaat.view_jemaat', compact('dataJemaat', 'keyword'));
    }

    public function indexKematian(Request $request)
    {
        $keyword = $request->input('search');
        $dataJemaat = DataJemaat::where('status_hidup', 'Meninggal')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('warga_blok', 'like', "%{$keyword}%")
                        ->orWhere('nama_kepala_keluarga', 'like', "%{$keyword}%");
                });
            })
            ->paginate(10);
        return view('admin.jemaat.view_jemaat_meninggal', compact('dataJemaat', 'keyword',));
    }

    public function createForm()
    {
        $dataJemaat = DataJemaat::all();
        return view('admin.jemaat.add_jemaat', compact('dataJemaat'));
    }

    public function detailJemaat($id)
    {
        $dataJemaat = DataJemaat::findOrFail($id);
        return view('admin.jemaat.detail_jemaat', compact('dataJemaat'));
    }

    public function storeData(Request $request)
    {
        $validatedData = $request->validate([
            'nama_kepala_keluarga' => 'required|string',
            'nomor_induk' => 'required|integer',
            'nama' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'warga_blok' => 'required|string',
            'alamat' => 'required|string',
            'ayah' => 'nullable|string',
            'ibu' => 'nullable|string',
            'status' => 'required|string',
            'suami' => 'nullable|string',
            'istri' => 'nullable|string',
            'jenis_kelamin' => 'required|string',
            'tanggal_baptis_anak' => 'nullable|date',
            'tanggal_baptis_sidi' => 'nullable|date',
            'tanggal_baptis_dewasa' => 'nullable|date',
            'tempat_baptis_anak' => 'nullable|string',
            'tempat_baptis_sidi' => 'nullable|string',
            'tempat_baptis_dewasa' => 'nullable|string',
            'anak_dibaptis_oleh' => 'nullable|string',
            'sidi_dibaptis_oleh' => 'nullable|string',
            'dewasa_dibaptis_oleh' => 'nullable|string',
            'tanggal_pemberkatan_nikah' => 'nullable|date',
            'tempat_pemberkatan_nikah' => 'nullable|string',
            'pemberkatan_oleh' => 'nullable|string',
            'dari' => 'nullable|string',
            'ke' => 'nullable|string',
            'status_hidup' => 'required|string',
            'nomor' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $validatedData['nomor'] = $validatedData['nomor'] ?? '-';
        DataJemaat::create($validatedData);

        return redirect()->route('admin_jemaat')->with('success', 'Data Jemaat berhasil disimpan!');
    }

    public function showData(Request $request)
    {
        $keyword = $request->input('search');

        $dataJemaat = DataJemaat::when($keyword, function ($query) use ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%")
                ->orWhere('warga_blok', 'like', "%{$keyword}%")
                ->orWhere('nama_kepala_keluarga', 'like', "%{$keyword}%");
        })->paginate(10);

        $dataInventaris = DataInv::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_barang', 'like', "%{$keyword}%")
                ->orWhere('nomor_barang', 'like', "%{$keyword}%")
                ->orWhere('kepemilikan', 'like', "%{$keyword}%");
        })->paginate(10);

        return view('jemaat.DataInv', compact('dataJemaat', 'dataInventaris', 'keyword'));
    }

    public function edit($id)
    {
        $dataJemaat = DataJemaat::findOrFail($id);
        return view('admin.jemaat.edit_jemaat', compact('dataJemaat'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([

            'nomor_induk' => 'required|integer',
            'nama_kepala_keluarga' => 'required|string',
            'nama' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'warga_blok' => 'required|string',
            'alamat' => 'required|string',
            'ayah' => 'nullable|string',
            'ibu' => 'nullable|string',
            'status' => 'required|string',
            'suami' => 'nullable|string',
            'istri' => 'nullable|string',
            'jenis_kelamin' => 'required|string',
            'tanggal_baptis_anak' => 'nullable|date',
            'tanggal_baptis_sidi' => 'nullable|date',
            'tanggal_baptis_dewasa' => 'nullable|date',
            'tempat_baptis_anak' => 'nullable|string',
            'tempat_baptis_sidi' => 'nullable|string',
            'tempat_baptis_dewasa' => 'nullable|string',
            'anak_dibaptis_oleh' => 'nullable|string',
            'sidi_dibaptis_oleh' => 'nullable|string',
            'dewasa_dibaptis_oleh' => 'nullable|string',
            'tanggal_pemberkatan_nikah' => 'nullable|date',
            'tempat_pemberkatan_nikah' => 'nullable|string',
            'pemberkatan_oleh' => 'nullable|string',
            'dari' => 'nullable|string',
            'ke' => 'nullable|string',
            'status_hidup' => 'required|string',
            'nomor' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $validatedData['nomor'] = $validatedData['nomor'] ?? '-';

        $dataJemaat = DataJemaat::findOrFail($id);
        $dataJemaat->update($validatedData);

        return redirect()->route('admin_jemaat', ['id' => $id])->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $dataJemaat = DataJemaat::findOrFail($id);
        $dataJemaat->delete();

        return redirect()->route('admin_jemaat', ['id' => $id])->with('success', 'Data berhasil dihapus!');
    }
}
