<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
  public function index()
  {
    $bukus = Buku::all();
    return view('buku.index', compact('bukus'));
  }

  public function create()
  {
    return view('buku.create');
  }

  public function store(Request $request)
  {
    $request->validate([
      'kode_buku'  => 'required|string|max:20|unique:buku,kode_buku',
      'judul_buku' => 'required|string|max:100',
      'kategori'   => 'required|string|max:50',
    ]);

    Buku::create([
      'kode_buku'  => $request->kode_buku,
      'judul_buku' => $request->judul_buku,
      'kategori'   => $request->kategori,
    ]);

    return redirect()->route('buku.index')
      ->with('success', 'Data berhasil ditambahkan');
  }
}
