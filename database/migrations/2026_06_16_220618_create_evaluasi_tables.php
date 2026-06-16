<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluasi_unit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_evaluasi')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('unit')->cascadeOnDelete();
            $table->foreignId('instrumen_id')->constrained('instrumen')->cascadeOnDelete();
            $table->enum('status_pengisian', ['belum', 'mandiri_selesai', 'final_selesai'])->default('belum');
            $table->timestamps();

            $table->unique(['periode_id', 'unit_id']);
        });

        Schema::create('jawaban_pernyataan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluasi_unit_id')->constrained('evaluasi_unit')->cascadeOnDelete();
            $table->foreignId('pernyataan_id')->constrained('pernyataan')->cascadeOnDelete();
            $table->boolean('is_na')->default(false);
            $table->foreignId('pilihan_mandiri_id')->nullable()->constrained('pilihan')->nullOnDelete();
            $table->text('kondisi_faktual')->nullable();
            $table->foreignId('pilihan_nilai_mandiri_id')->nullable()->constrained('pilihan')->nullOnDelete();
            $table->text('catatan_mandiri')->nullable();
            $table->foreignId('pilihan_final_id')->nullable()->constrained('pilihan')->nullOnDelete();
            $table->foreignId('pilihan_nilai_final_id')->nullable()->constrained('pilihan')->nullOnDelete();
            $table->text('catatan_final')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->timestamps();

            $table->unique(['evaluasi_unit_id', 'pernyataan_id']);
        });

        Schema::create('bukti_dukung', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jawaban_pernyataan_id')->constrained('jawaban_pernyataan')->cascadeOnDelete();
            $table->string('original_name');
            $table->string('path');
            $table->string('mime', 50);
            $table->unsignedInteger('size_bytes');
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_dukung');
        Schema::dropIfExists('jawaban_pernyataan');
        Schema::dropIfExists('evaluasi_unit');
    }
};
