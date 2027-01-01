<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ocr_ekstraksi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('dokumen_id')->unique()->constrained('dokumen_pendaftaran')->cascadeOnDelete();
            $table->enum('engine_terpilih', ['tesseract', 'easyocr', 'paddleocr'])->index();
            $table->longText('raw_text_extracted')->nullable();
            $table->json('parsed_json_result')->nullable();
            $table->decimal('avg_confidence_score', 5, 2)->default(0.00);
            $table->boolean('is_corrected_by_user')->default(false)->index();
            $table->json('corrected_json_data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ocr_ekstraksi');
    }
};

