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
        Schema::create('esd_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('thumbnail')->nullable(); // untuk thumbnail utama
            $table->string('foto_kegiatan')->nullable(); // untuk satu foto kegiatan
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->string('link_modul')->nullable(); // link Google Drive modul ajar
            $table->string('media_pembelajaran')->nullable(); // link Google Drive media pembelajaran

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('esd_classes');
    }
};
