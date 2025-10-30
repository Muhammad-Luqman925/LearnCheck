<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * 🔹 Update tabel quiz_answers
         */
        Schema::table('quiz_answers', function (Blueprint $table) {
            // Level kesulitan soal yang disajikan (mudah/sedang/sulit)
            $table->enum('served_difficulty', ['mudah', 'sedang', 'sulit'])
                ->nullable()
                ->after('score');

            // Materi/topik soal (agar tidak perlu join ke tabel questions)
            $table->unsignedBigInteger('topic_id')
                ->nullable()
                ->after('served_difficulty');

            // Urutan penyajian soal
            $table->smallInteger('item_order')
                ->nullable()
                ->after('topic_id');

            // Menandai soal konfirmasi (digunakan dalam rule 12–15 soal)
            $table->boolean('is_confirmation')
                ->default(false)
                ->after('item_order');

            // (Opsional) Waktu menjawab dalam detik
            $table->integer('response_time')
                ->nullable()
                ->after('is_confirmation');
        });

        /**
         * 🔹 Update tabel quiz_sessions
         */
        Schema::table('quiz_sessions', function (Blueprint $table) {
            // Jumlah total soal yang benar-benar dijalankan (bisa 12–15)
            $table->integer('total_items')
                ->default(0)
                ->after('total_questions');

            // Jumlah topik yang sudah berstatus tuntas
            $table->integer('num_topics_tuntas')
                ->default(0)
                ->after('total_items');

            // Alasan berhenti: tuntas3, min12, max15, time, manual
            $table->string('stopped_by', 20)
                ->nullable()
                ->after('num_topics_tuntas');

            // Versi aturan adaptif (berguna jika sistem nanti diupgrade)
            $table->string('ruleset_version', 20)
                ->nullable()
                ->after('stopped_by');
        });
    }

    public function down(): void
    {
        /**
         * Rollback perubahan di atas
         */
        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->dropColumn([
                'served_difficulty',
                'topic_id',
                'item_order',
                'is_confirmation',
                'response_time',
            ]);
        });

        Schema::table('quiz_sessions', function (Blueprint $table) {
            $table->dropColumn([
                'total_items',
                'num_topics_tuntas',
                'stopped_by',
                'ruleset_version',
            ]);
        });
    }
};
