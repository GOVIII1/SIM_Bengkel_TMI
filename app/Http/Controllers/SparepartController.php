<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\Http\Request;
use App\Imports\SparepartImport;
use Maatwebsite\Excel\Facades\Excel;

class SparepartController extends Controller
{
  
    public function index() {
        $spareparts = Sparepart::all();
        return view('sparepart.index', compact('spareparts'));
    }
    public function store(Request $request) {
        Sparepart::create($request->all());
        return redirect()->back()->with('success', 'Data berhasil ditambah!');
    }

    // Fungsi Import Excel
    public function importExcel(Request $request) {
        Excel::import(new SparepartImport, $request->file('file_excel'));
        return redirect()->back()->with('success', 'Data Excel .xlsx Berhasil Masuk!');
    }

    public function update(Request $request, string $id) {
        $sparepart = Sparepart::query()->find($id);
        $sparepart->update($request->all());
        return redirect()->back()->with('success', 'Data berhasil diupdate!');
    }

    public function destroy(string $id) {
        Sparepart::destroy($id);
        
        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}