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
        Schema::create('topics', function (Blueprint $table) {
            $table->id();

            // 🔹 Nama dan deskripsi topik
            $table->string('name'); // nama topik
            $table->text('description')->nullable(); // deskripsi umum topik
            $table->text('feedback')->nullable(); // umpan balik umum per topik

            // 🔹 Status aktif (bisa diatur dosen)
            $table->boolean('is_active')->default(true);

            // 🔹 Soft delete untuk menjaga histori
            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};
