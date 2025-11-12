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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
        $table->text('content'); // isi komentar
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // siapa yang komentar
        $table->unsignedBigInteger('parent_id')->nullable(); // untuk balasan komentar
        $table->morphs('commentable'); // polymorphic: bisa untuk materi atau esd_class
        $table->timestamps();

        // Jika komentar adalah balasan komentar lain
        $table->foreign('parent_id')->references('id')->on('comments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
