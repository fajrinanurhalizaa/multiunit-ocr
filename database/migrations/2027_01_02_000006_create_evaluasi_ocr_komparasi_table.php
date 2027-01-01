<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluasi_ocr_komparasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('dokumen_id')->constrained('dokumen_pendaftaran')->cascadeOnDelete();
            $table->string('engine_name', 50);
            $table->longText('ground_truth_text');
            $table->longText('ocr_output_text');
            $table->decimal('cer_score', 5, 2);
            $table->decimal('wer_score', 5, 2);
            $table->decimal('field_accuracy_percent', 5, 2);
            $table->unsignedInteger('processing_time_ms');
            $table->timestamps();

            $table->unique(['dokumen_id', 'engine_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluasi_ocr_komparasi');
    }
};

