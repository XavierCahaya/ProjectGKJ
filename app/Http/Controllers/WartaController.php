<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WartaKegiatan;
use App\Models\WartaTerkini;
use Carbon\Carbon;

class WartaController extends Controller
{
    public function index()
    {
        $WartaKegiatan = WartaKegiatan::all();
        $WartaTerkini = WartaTerkini::all();

        return view('admin.warta.view_warta', compact('WartaKegiatan', 'WartaTerkini'));
    }

    public function createFormKegiatan()
    {
        return view('admin.warta.kegiatan.add_warta');
    }
    public function detailKegiatan($id)
    {
        $WartaKegiatan = WartaKegiatan::findOrFail($id);
        return view('admin.warta.kegiatan.detail_warta', compact('WartaKegiatan'));
    }
    public function editKegiatan($id)
    {
        $WartaKegiatan = WartaKegiatan::findOrFail($id);

        return view('admin.warta.kegiatan.edit_warta', compact('WartaKegiatan'));
    }
    public function storeDataWartaKegiatan(Request $request)
    {
        $validatedData = $request->validate([
            'nama_kegiatan' => 'required|string',
            'blok' => 'nullable|string',
            'tempat' => 'required|string',
            'alamat' => 'required|string',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'keterangan' => 'nullable|string',
        ]);

        $validatedData['jam'] = Carbon::parse($request->jam)->format('H:i');

        WartaKegiatan::create($validatedData);

        return redirect()->route('admin_warta')
            ->with('success', 'Warta Kegiatan Sudah Berhasil Ditambahkan');
    }

    public function updateDataWartaKegiatan(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required|exists:warta_kegiatan,id',
            'nama_kegiatan' => 'nullable|string',
            'blok' => 'nullable|string',
            'tempat' => 'nullable|string',
            'alamat' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'jam' => 'nullable',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->has('jam')) {
            $validatedData['jam'] = Carbon::parse($request->jam)->format('H:i');
        }

        $wartaKegiatan = WartaKegiatan::findOrFail($request->id);
        $wartaKegiatan->update($validatedData);

        return redirect()->route('admin_warta')
            ->with('success', 'Warta Kegiatan Sudah Berhasil Diedit');
    }

    public function destroyDataWartaKegiatan($id)
    {
        $wartaKegiatan = WartaKegiatan::findOrFail($id);
        $wartaKegiatan->delete();

        return redirect()->route('admin_warta')
            ->with('success', 'Warta Kegiatan Sudah Berhasil Dihapus');
    }

    public function createFormTerkini()
    {
        return view('admin.warta.terkini.add_warta');
    }

    public function detailTerkini($id)
    {
        $WartaTerkini = WartaTerkini::findOrFail($id);

        // dd($WartaTerkini); // Debugging output
        return view('admin.warta.terkini.detail_warta', compact('WartaTerkini'));
    }

    public function editTerkini($id)
    {
        $WartaTerkini = WartaTerkini::findOrFail($id);

        // dd($WartaTerkini); // Debugging output
        return view('admin.warta.terkini.edit_warta', compact('WartaTerkini'));
    }

    public function storeDataWartaTerkini(Request $request)
    {
        $validatedData = $request->validate([
            'nama_terkini' => 'required|string',
            'nama' => 'nullable|string',
            'blok' => 'nullable|string',
            'tempat' => 'nullable|string',
            'alamat' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'jam' => 'nullable|date_format:H:i',
            'keterangan' => 'required|string',
        ]);


        if ($request->has('jam')) {
            $validatedData['jam'] = Carbon::parse($request->jam)->format('H:i');
        }

        WartaTerkini::create($validatedData);

        return redirect()->route('admin_warta')
            ->with('success', 'Warta Terkini Sudah Berhasil Ditambahkan');
    }

    public function updateDataWartaTerkini(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required|exists:warta_terkini,id',
            'nama_terkini' => 'required|string',
            'nama' => 'nullable|string',
            'blok' => 'nullable|string',
            'tempat' => 'nullable|string',
            'alamat' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'jam' => 'nullable',
            'keterangan' => 'required|string',
        ]);

        if ($request->has('jam')) {
            $validatedData['jam'] = Carbon::parse($request->jam)->format('H:i');
        }

        $wartaTerkini = WartaTerkini::findOrFail($request->id);
        $wartaTerkini->update($validatedData);


        return redirect()->route('admin_warta')
            ->with('success', 'Warta Terkini Sudah Berhasil Diedit');
    }

    public function destroyDataWartaTerkini($id)
    {
        $wartaTerkini = WartaTerkini::findOrFail($id);
        $wartaTerkini->delete();

        return redirect()->route('admin_warta')
            ->with('success', 'Warta Terkini Sudah Berhasil Dihapus');
    }

    public function showData()
    {
        $WartaKegiatan = WartaKegiatan::all();
        $WartaTerkini = WartaTerkini::all();
        return view('jemaat.Beranda', compact('WartaKegiatan', 'WartaTerkini'));
    }
}

