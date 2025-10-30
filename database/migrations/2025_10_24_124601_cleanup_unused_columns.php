<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bersihkan kolom-kolom yang tidak digunakan agar database lebih ringan.
     */
    public function up(): void
    {
        // 🧩 1️⃣ diagnostics
        if (Schema::hasTable('diagnostics')) {
            Schema::table('diagnostics', function (Blueprint $table) {
                if (Schema::hasColumn('diagnostics', 'classification')) {
                    $table->dropColumn('classification');
                }
            });
        }

        // 🧩 2️⃣ quiz_answers
        if (Schema::hasTable('quiz_answers')) {
            Schema::table('quiz_answers', function (Blueprint $table) {
                $columns = [
                    'score', 'served_difficulty', 'topic_id',
                    'item_order', 'is_confirmation', 'response_time',
                ];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('quiz_answers', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        // 🧩 3️⃣ quiz_sessions
        if (Schema::hasTable('quiz_sessions')) {
            Schema::table('quiz_sessions', function (Blueprint $table) {
                $columns = [
                    'total_score', 'total_questions', 'total_items',
                    'num_topics_tuntas', 'ruleset_version', 'topic_progress',
                ];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('quiz_sessions', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        // 🧩 4️⃣ quiz_session_topics
        if (Schema::hasTable('quiz_session_topics')) {
            Schema::table('quiz_session_topics', function (Blueprint $table) {
                $columns = ['num_items', 'num_score3', 'num_score0', 'last_level', 'tuntas_at'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('quiz_session_topics', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        // 🧩 5️⃣ sessions (opsional, aman kalau mau tetap simpan IP)
        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                $columns = ['ip_address', 'user_agent'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('sessions', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        // Tidak perlu rollback (karena ini hanya bersih-bersih)
    }
};
