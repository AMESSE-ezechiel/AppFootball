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
        Schema::table('football_matches', function (Blueprint $table) {
            $table->time('match_time')->nullable();
            $table->string('match_type')->nullable();
            $table->string('referee')->nullable();
            $table->string('status')->default('Prévu');
            $table->string('score')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('football_matches', function (Blueprint $table) {
            $table->dropColumn(['match_time', 'match_type', 'referee', 'status', 'score']);
        });
    }
};
