<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Renungan;

class RenunganController extends Controller
{
    public function createForm()
    {
        return view('admin.Adminrenungan');
    }

    public function storeData(Request $request)
    {
        $validatedData = $request->validate([
            'judul_renungan' => 'required|string',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx,ppt,pptx,txt|max:51200',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $fileName);
            $validatedData['file'] = $fileName;
        }
        Renungan::create($validatedData);
        return redirect()->route('admin_renungan')->with('success', 'Renungan berhasil di posting');
    }

    public function showData()
    {
        $dataRenungan = Renungan::all();
        return view('jemaat.renungan', compact('dataRenungan'));
    }
}
