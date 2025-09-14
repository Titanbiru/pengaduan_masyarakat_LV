<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_pengaduan', function (Blueprint $table) {
            $table->string('id_pengaduan', 10)->primary();
            $table->string('nik', 16);
            $table->text('isi_laporan');
            $table->enum('status', ['0', 'proses', 'selesai'])->default('0');
            $table->date('tgl_pengaduan');
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->foreign('nik')->references('nik')->on('tb_masyarakat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_pengaduan');
    }
};
