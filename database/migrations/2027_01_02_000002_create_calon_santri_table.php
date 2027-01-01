<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calon_santri', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('unit_id')->constrained('unit_pendidikan')->restrictOnDelete();
            $table->string('tahun_ajaran', 9)->default('2026/2027')->index();
            $table->string('nomor_pendaftaran', 30)->unique();
            $table->char('nik', 16)->nullable()->index();
            $table->string('nisn', 20)->nullable()->index();
            $table->string('nama_santri', 150);
            $table->string('tempat_lahir', 50)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_ayah', 100)->nullable();
            $table->string('nama_ibu', 100)->nullable();
            $table->string('no_hp_wali', 20)->nullable();
            $table->string('no_ijazah', 50)->nullable();
            $table->string('sekolah_asal', 100)->nullable();
            $table->enum('status_pendaftaran', [
                'draft',
                'submitted',
                'menunggu_verifikasi',
                'revisi',
                'diterima',
                'ditolak',
            ])->default('draft')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calon_santri');
    }
};

