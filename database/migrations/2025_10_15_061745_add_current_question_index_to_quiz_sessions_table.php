<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('quiz_sessions', 'current_question_index')) {
                $table->unsignedInteger('current_question_index')
                      ->default(0)
                      ->after('current_topic_index')
                      ->comment('Nomor soal yang sedang dikerjakan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('quiz_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('quiz_sessions', 'current_question_index')) {
                $table->dropColumn('current_question_index');
            }
        });
    }
};
