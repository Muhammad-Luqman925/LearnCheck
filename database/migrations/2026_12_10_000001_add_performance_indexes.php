<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_sessions', function (Blueprint $table) {
            $table->index(['user_id', 'quiz_id', 'finished_at'], 'idx_qs_user_quiz_finished');
            $table->index('finished_at', 'idx_qs_finished_at');
        });

        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->index(['quiz_session_id', 'question_id'], 'idx_qa_session_question');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->index(['topic_id', 'difficulty', 'is_active'], 'idx_q_topic_diff_active');
        });

        if (! Schema::hasColumn('users', 'university')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('university')->nullable()->after('nim');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->index(['role', 'university'], 'idx_users_role_university');
        });
    }

    public function down(): void
    {
        Schema::table('quiz_sessions', function (Blueprint $table) {
            $table->dropIndex('idx_qs_user_quiz_finished');
            $table->dropIndex('idx_qs_finished_at');
        });

        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->dropIndex('idx_qa_session_question');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex('idx_q_topic_diff_active');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role_university');
        });
    }
};
