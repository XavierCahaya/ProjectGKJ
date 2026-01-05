<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataInv;
use App\Models\DataJemaat;

class DataInvController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('search');
        $dataInventaris = DataInv::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_barang', 'like', "%{$keyword}%")
                ->orWhere('nomor_barang', 'like', "%{$keyword}%")
                ->orWhere('kepemilikan', 'like', "%{$keyword}%");
        })->paginate(10);
        return view('admin.inventaris.view_inventaris', compact('dataInventaris', 'keyword'));
    }
    public function createForm()
    {
        $dataInventaris = DataInv::all();
        return view('admin.inventaris.add_inventaris', compact('dataInventaris'));
    }

    public function storeData(Request $request)
    {
        $validatedData = $request->validate([
            'nama_barang' => 'required|string',
            'nomor_barang' => 'nullable|integer',
            'kepemilikan' => 'required|string',
            'jumlah' => 'nullable|integer',
        ]);

        DataInv::create($validatedData);
        return redirect()->route('admin_inv')
            ->with('success', 'Warta Terkini Sudah Berhasil Dihapus');
    }


    public function showData()
    {
        $dataJemaat = DataJemaat::all();
        $dataInventaris = DataInv::all();

        return view('jemaat.DataInv', compact('dataJemaat', 'dataInventaris'));
    }

    public function detailInventaris($id)
    {
        $dataInventaris = DataInv::findOrFail($id);
        return view('admin.inventaris.detail_inventaris', compact('dataInventaris'));
    }

    public function edit($id)
    {
        $dataInventaris = DataInv::findOrFail($id);
        return view('admin.inventaris.edit_inventaris', compact('dataInventaris'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama_barang' => 'required|string',
            'nomor_barang' => 'required|integer',
            'kepemilikan' => 'required|string',
            'jumlah' => 'required|integer',
        ]);

        $dataInventaris = DataInv::findOrFail($id);
        $dataInventaris->update($validatedData);

        return redirect()->route('admin.inventaris', ['id' => $id])->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $dataInventaris = DataInv::findOrFail($id);
        $dataInventaris->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
