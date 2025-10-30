<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->string('confidence_concept', 50)->change();
            $table->string('confidence_reason', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->enum('confidence_concept', [
                'sangat_yakin', 
                'yakin', 
                'tidak_yakin', 
                'sama_sekali_tidak_yakin'
            ])->change();

            $table->enum('confidence_reason', [
                'sangat_yakin', 
                'yakin', 
                'tidak_yakin', 
                'sama_sekali_tidak_yakin'
            ])->change();
        });
    }
};
