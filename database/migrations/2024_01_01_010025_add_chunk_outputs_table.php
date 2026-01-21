<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chunks', function (Blueprint $table) {
            $table->longText('summary_text')->nullable()->after('text');
            $table->longText('translated_text')->nullable()->after('summary_text');
            $table->unsignedSmallInteger('attempts')->default(0)->after('tokens_estimate');
        });
    }

    public function down(): void
    {
        Schema::table('chunks', function (Blueprint $table) {
            $table->dropColumn(['summary_text', 'translated_text', 'attempts']);
        });
    }
};
