<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_session_topics', function (Blueprint $table) {
            $table->id();

            // Relasi ke sesi kuis
            $table->foreignId('quiz_session_id')
                ->constrained()
                ->cascadeOnDelete();

            // Relasi ke topik materi
            $table->foreignId('topic_id')
                ->constrained()
                ->cascadeOnDelete();

            // Status pemahaman mahasiswa pada topik ini
            $table->enum('status', ['paham', 'parsial', 'miskonsepsi', 'belum'])
                ->default('belum');

            // Jumlah butir yang dikerjakan pada topik ini
            $table->integer('num_items')->default(0);

            // Jumlah skor 3 dan 0 untuk menentukan tingkat pemahaman
            $table->integer('num_score3')->default(0);
            $table->integer('num_score0')->default(0);

            // Level terakhir soal yang diberikan
            $table->enum('last_level', ['mudah', 'sedang', 'sulit'])
                ->nullable();

            // Waktu topik dinyatakan tuntas
            $table->timestamp('tuntas_at')->nullable();

            $table->timestamps();

            // Setiap kombinasi quiz_session_id dan topic_id harus unik
            $table->unique(['quiz_session_id', 'topic_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_session_topics');
    }
};
