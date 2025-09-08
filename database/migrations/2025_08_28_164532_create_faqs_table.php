<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');

            // Relasi ke Unit Kerja
            $table->foreignId('unit_kerja_id')
                ->constrained('unit_kerjas')
                ->restrictOnDelete();

            // Relasi ke Layanan
            $table->foreignId('layanan_id')
                ->constrained('layanans')
                ->cascadeOnDelete();

            // Relasi ke Sub Layanan
            $table->foreignId('sub_layanan_id')
                ->constrained('sub_layanans')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
