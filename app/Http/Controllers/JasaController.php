<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use Illuminate\Http\Request;

class JasaController extends Controller
{
    # Fungsi nampilin daftar jasa
    public function index() {
        $jasas = Jasa::all();
        return view('jasa.index', compact('jasas'));
    }

    # Fungsi simpan data jasa baru
    public function store(Request $request) {
        Jasa::create($request->all());
        return redirect()->back()->with('success', 'Jasa berhasil ditambah!');
    }
}