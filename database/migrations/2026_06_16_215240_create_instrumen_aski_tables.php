<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instrumen', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['ASKI-UK', 'ASKI-UP']);
            $table->year('tahun');
            $table->string('versi', 10)->default('1.0');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['jenis', 'tahun', 'versi']);
        });

        Schema::create('aspek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrumen_id')->constrained('instrumen')->cascadeOnDelete();
            $table->string('nomor', 10);
            $table->string('nama');
            $table->decimal('bobot_aspek', 5, 4);
            $table->unsignedSmallInteger('urutan');
            $table->timestamps();
        });

        Schema::create('sub_aspek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspek_id')->constrained('aspek')->cascadeOnDelete();
            $table->string('nomor', 10);
            $table->string('nama');
            $table->decimal('bobot_sub_aspek', 5, 4);
            $table->unsignedSmallInteger('urutan');
            $table->timestamps();
        });

        Schema::create('bagian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_aspek_id')->constrained('sub_aspek')->cascadeOnDelete();
            $table->enum('kode', ['A', 'B']);
            $table->enum('nama', ['Elektronik', 'Konvensional']);
            $table->unsignedSmallInteger('urutan');
            $table->timestamps();
        });

        Schema::create('pernyataan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_aspek_id')->constrained('sub_aspek')->cascadeOnDelete();
            $table->foreignId('bagian_id')->nullable()->constrained('bagian')->cascadeOnDelete();
            $table->string('nomor', 10);
            $table->text('teks');
            $table->unsignedSmallInteger('urutan');
            $table->timestamps();
        });

        Schema::create('pilihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pernyataan_id')->constrained('pernyataan')->cascadeOnDelete();
            $table->tinyInteger('level');
            $table->smallInteger('skor');
            $table->text('keterangan')->nullable();
            $table->text('kriteria')->nullable();
            $table->unsignedSmallInteger('urutan');
            $table->timestamps();

            $table->unique(['pernyataan_id', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pilihan');
        Schema::dropIfExists('pernyataan');
        Schema::dropIfExists('bagian');
        Schema::dropIfExists('sub_aspek');
        Schema::dropIfExists('aspek');
        Schema::dropIfExists('instrumen');
    }
};
