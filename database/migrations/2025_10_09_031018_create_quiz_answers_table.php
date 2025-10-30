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
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();

            // 🔹 Tier 1: Jawaban konsep
            $table->text('selected_answer')->nullable(); 

            // 🔹 Tier 3: Alasan yang dipilih
            $table->text('selected_reason')->nullable(); 

            // 🔹 Tier 2: Keyakinan terhadap jawaban konsep
            $table->enum('confidence_concept', [
                'sangat_yakin', 
                'yakin', 
                'tidak_yakin', 
                'sama_sekali_tidak_yakin'
            ])->nullable();

            // 🔹 Tier 4: Keyakinan terhadap alasan
            $table->enum('confidence_reason', [
                'sangat_yakin', 
                'yakin', 
                'tidak_yakin', 
                'sama_sekali_tidak_yakin'
            ])->nullable();

            // 🔹 Status kebenaran jawaban & alasan
            $table->boolean('is_correct_answer')->default(false);
            $table->boolean('is_correct_reason')->default(false);

            // 🔹 Relasi ke tabel lain
            $table->foreignId('quiz_session_id')
                ->constrained('quiz_sessions')
                ->cascadeOnDelete();

            // 💡 penting: jangan cascade ke questions, tapi null on delete
            $table->foreignId('question_id')
                ->nullable()
                ->constrained('questions')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
    }
};
