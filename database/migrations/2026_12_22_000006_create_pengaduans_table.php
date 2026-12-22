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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pelapor');
            $table->string('alamat_pelapor');
            $table->string('no_hp_pelapor');
            $table->foreignId('jenis_fasilitas_id')->constrained('jenis_fasilitas')->cascadeOnDelete();
            $table->foreignId('fasilitas_id')->nullable()->constrained('fasilitas')->nullOnDelete();
            $table->foreignId('rt_id')->constrained('rts')->cascadeOnDelete();
            $table->text('deskripsi');
            $table->enum('tingkat_keparahan', ['ringan', 'sedang', 'berat']);
            $table->string('foto_kerusakan');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->enum('status', [
                'diterima',
                'verifikasi_rt',
                'verifikasi_kadus',
                'terverifikasi',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('diterima');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
