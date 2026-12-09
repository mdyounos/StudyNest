<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();

            $table->string('subject_slug');
            $table->unsignedInteger('chapter_index');

            $table->longText('bangla_note')->nullable();
            $table->longText('english_note')->nullable();

            $table->timestamps();

            $table->unique(['subject_slug', 'chapter_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
