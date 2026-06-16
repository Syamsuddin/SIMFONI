<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_evaluasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluasi_unit_id')->unique()->constrained('evaluasi_unit')->cascadeOnDelete();
            $table->decimal('nilai_total', 6, 2);
            $table->string('predikat_kode', 5);
            $table->string('predikat_label');
            $table->json('rincian');
            $table->timestamp('dibekukan_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_evaluasi');
    }
};
