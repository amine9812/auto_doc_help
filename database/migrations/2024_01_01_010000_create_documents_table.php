<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('original_filename');
            $table->string('stored_path');
            $table->string('source_lang', 8)->nullable();
            $table->string('status')->default('PENDING');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->unsignedInteger('pages')->nullable();
            $table->unsignedInteger('total_chunks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
