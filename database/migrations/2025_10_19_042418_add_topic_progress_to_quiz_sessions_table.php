<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('quiz_sessions', function (Blueprint $table) {
            // 🔹 Kolom untuk menyimpan progres adaptif per topik
            if (!Schema::hasColumn('quiz_sessions', 'topic_progress')) {
                $table->json('topic_progress')->nullable()->after('topic_order')
                    ->comment('Menyimpan skor dan status per topik: {topic_id: {scores:[], status:""}}');
            }

            // (Opsional, tapi berguna)
            if (!Schema::hasColumn('quiz_sessions', 'total_items')) {
                $table->integer('total_items')->default(0)->after('current_question_index');
            }
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::table('quiz_sessions', function (Blueprint $table) {
            $table->dropColumn(['topic_progress', 'total_items']);
        });
    }
};
