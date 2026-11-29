<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('nomor_anggota', 20)->unique();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('status', 10)->default('aktif'); // aktif | nonaktif
            $table->date('tgl_daftar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
