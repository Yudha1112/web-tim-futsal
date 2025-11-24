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
    Schema::create('games', function (Blueprint $table) {
        $table->id();
        $table->foreignId('home_team_id')->constrained('teams')->onDelete('cascade');
        $table->foreignId('away_team_id')->constrained('teams')->onDelete('cascade');
        $table->dateTime('match_date'); // Tetap boleh pakai nama kolom match_date
        $table->string('location');
        $table->integer('score_home')->default(0);
        $table->integer('score_away')->default(0);
        // Status: scheduled, ongoing, finished
        $table->enum('status', ['scheduled', 'ongoing', 'finished'])->default('scheduled');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
