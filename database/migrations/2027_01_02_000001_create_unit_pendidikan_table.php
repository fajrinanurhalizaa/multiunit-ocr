<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_pendidikan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_unit', 50);
            $table->enum('jenjang', ['pondok', 'sd', 'smp', 'ma', 'smk'])->index();
            $table->unsignedInteger('kuota_penerimaan')->default(0);
            $table->string('syarat_ijazah_asal', 50);
            $table->boolean('status_aktif')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('unit_id')
                ->references('id')
                ->on('unit_pendidikan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
        });

        Schema::dropIfExists('unit_pendidikan');
    }
};

