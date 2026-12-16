<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
  public function inner()
  {
    $data = Peminjaman::join('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
      ->join('books', 'books.id', '=', 'peminjaman.book_id')
      ->select('anggota.nama', 'books.judul', 'peminjaman.tanggal_pinjam')
      ->get();

    return view('join.inner', compact('data'));
  }

  public function left()
  {
    $data = Anggota::leftJoin('peminjaman', 'anggota.id', '=', 'peminjaman.anggota_id')
      ->select('anggota.nama', 'peminjaman.tanggal_pinjam')
      ->get();

    return view('join.left', compact('data'));
  }

  public function relasi()
  {
    $data = Peminjaman::with(['anggota', 'buku'])->get();

    return view('join.relasi', compact('data'));
  }

  public function aktif()
  {
    $data = Anggota::has('peminjaman')->get();

    return view('join.aktif', compact('data'));
  }

  public function jumlah()
  {
    $data = Anggota::withCount('peminjaman')->get();

    return view('join.jumlah', compact('data'));
  }

  public function innerJson()
  {
    $data = Peminjaman::join('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
      ->join('books', 'books.id', '=', 'peminjaman.book_id')
      ->select('anggota.nama', 'books.judul', 'peminjaman.tanggal_pinjam')
      ->get();

    return response()->json($data);
  }

  public function leftJson()
  {
    $data = Anggota::leftJoin('peminjaman', 'anggota.id', '=', 'peminjaman.anggota_id')
      ->select('anggota.nama', 'peminjaman.tanggal_pinjam')
      ->get();

    return response()->json($data);
  }

  public function rightJson()
  {
    $data = Peminjaman::rightJoin('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
      ->select('anggota.nama', 'peminjaman.tanggal_pinjam')
      ->get();

    return response()->json($data);
  }

  public function aktifJson()
  {
    $data = Anggota::has('peminjaman')->get();

    return response()->json($data);
  }

  public function jumlahJson()
  {
    $data = Anggota::withCount('peminjaman')->get();

    return response()->json($data);
  }
}
