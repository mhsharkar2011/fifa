<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('plays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_team_id')->constrained('teams');
            $table->foreignId('away_team_id')->constrained('teams');
            $table->foreignId('stadium_id')->constrained('stadiums');
            $table->dateTime('match_datetime');
            $table->string('stage'); // Group Stage, Round of 32, Round of 16, Quarter-final, Semi-final, Final
            $table->string('group_name')->nullable();
            $table->integer('home_score')->nullable();
            $table->integer('away_score')->nullable();
            $table->boolean('is_played')->default(false);
            $table->boolean('is_penalty_shootout')->default(false);
            $table->integer('home_penalty_score')->nullable();
            $table->integer('away_penalty_score')->nullable();
            $table->string('status')->default('scheduled'); // scheduled, live, completed, postponed
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('plays');
    }
};
