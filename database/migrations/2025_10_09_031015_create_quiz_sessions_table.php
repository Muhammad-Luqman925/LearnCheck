<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_sessions', function (Blueprint $table) {
            $table->id();

            // 🔹 Relasi ke tabel quizzes
            $table->foreignId('quiz_id')
                ->constrained('quizzes')
                ->cascadeOnDelete();

            // 🔹 Relasi ke mahasiswa (user)
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // 🔹 Urutan topik acak per mahasiswa
            $table->json('topic_order')->nullable();

            // 🔹 Index topik yang sedang dikerjakan (0 = pertama)
            $table->unsignedInteger('current_topic_index')->default(0);

            // 🔹 Level adaptif saat ini
            $table->enum('current_level', ['mudah', 'sedang', 'sulit'])->default('sedang');

            // 🔹 Apakah ini soal tambahan (extra)
            $table->boolean('extra_question')->default(false);

            // 🔹 Waktu mulai & selesai
            $table->dateTime('started_at')->nullable();
            $table->dateTime('finished_at')->nullable();

            // 🔹 Statistik hasil
            $table->float('total_score')->default(0);     // total skor
            $table->integer('total_questions')->default(0); // jumlah soal

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_sessions');
    }
};
