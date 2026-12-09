<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('peminjaman', function (Blueprint $table) {
      $table->id();
      $table->foreignId('anggota_id')->constrained('anggota');
      $table->foreignId('book_id')->constrained('books');
      $table->date('tanggal_pinjam');
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('peminjaman');
  }
};
