<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->enum('jenjang', ['S1', 'S2', 'S3'])->after('nama');
            $table->text('keterangan')->nullable()->after('jenjang');
        });
    }

    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropColumn(['jenjang', 'keterangan']);
        });
    }
};
