<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opd', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['super_admin', 'auditor', 'operator_opd', 'viewer']);
            $table->foreignId('opd_id')->nullable()->constrained('opd')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('unit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opd_id')->constrained('opd')->cascadeOnDelete();
            $table->enum('jenis', ['UK', 'UP']);
            $table->string('nama');
            $table->string('nama_kepala')->nullable();
            $table->string('jabatan_kepala')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['opd_id', 'jenis', 'nama']);
        });

        Schema::create('periode_evaluasi', function (Blueprint $table) {
            $table->id();
            $table->year('tahun')->unique();
            $table->enum('status', [
                'PERSIAPAN',
                'EVALUASI_MANDIRI',
                'PENILAIAN_MANDIRI',
                'EVALUASI_FINAL',
                'PENILAIAN_FINAL',
                'SELESAI',
            ])->default('PERSIAPAN');
            $table->date('tanggal_buka')->nullable();
            $table->date('tanggal_exit_meeting')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('penugasan_auditor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_evaluasi')->cascadeOnDelete();
            $table->foreignId('opd_id')->constrained('opd')->cascadeOnDelete();
            $table->foreignId('auditor_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['periode_id', 'opd_id']);
        });

        Schema::create('data_umum_opd', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_evaluasi')->cascadeOnDelete();
            $table->foreignId('opd_id')->constrained('opd')->cascadeOnDelete();
            $table->json('payload')->nullable();
            $table->timestamps();

            $table->unique(['periode_id', 'opd_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_umum_opd');
        Schema::dropIfExists('penugasan_auditor');
        Schema::dropIfExists('periode_evaluasi');
        Schema::dropIfExists('unit');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('opd');
    }
};
