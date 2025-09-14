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
        Schema::create('tb_tanggapan', function (Blueprint $table) {
            $table->string('id_tanggapan', 10)->primary();
            $table->string('id_pengaduan', 10);
            $table->string('nik',16);
            $table->text('tanggapan');
            $table->date('tgl_tanggapan');
            $table->timestamps();
            $table->foreign('id_pengaduan')->references('id_pengaduan')->on('tb_pengaduan')->onDelete('cascade');
            $table->foreign('nik')->references('nik')->on('tb_masyarakat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_tanggapan');
    }
};
