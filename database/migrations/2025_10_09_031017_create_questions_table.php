<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            // 🔹 Identitas dan level soal
            $table->string('name')->nullable(); // judul / kode soal
            $table->enum('level', ['mudah', 'sedang', 'sulit']); // tingkat kesulitan

            // 🔹 Tier 1: Pertanyaan konsep + opsi jawaban
            $table->text('question_text');
            $table->text('option_a')->nullable();
            $table->text('option_b')->nullable();
            $table->text('option_c')->nullable();
            $table->text('option_d')->nullable();
            $table->text('correct_answer_text')->nullable();

            // 🔹 Tier 3: Alasan + opsi alasan
            $table->text('reason_a')->nullable();
            $table->text('reason_b')->nullable();
            $table->text('reason_c')->nullable();
            $table->text('reason_d')->nullable();
            $table->text('correct_reason_text')->nullable();

            // 🔹 Relasi ke topik
            $table->foreignId('topic_id')
                  ->constrained('topics')
                  ->cascadeOnDelete();

            // 🔹 Status aktif dan soft delete
            $table->boolean('is_active')->default(true);
            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
