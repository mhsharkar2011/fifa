<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Play extends Model
{
    use HasFactory;

    protected $fillable = [
        'home_team_id', 'away_team_id', 'stadium_id', 'match_datetime',
        'stage', 'group_name', 'home_score', 'away_score', 'is_played',
        'is_penalty_shootout', 'home_penalty_score', 'away_penalty_score', 'status'
    ];

    protected $casts = [
        'match_datetime' => 'datetime',
        'is_played' => 'boolean',
        'is_penalty_shootout' => 'boolean',
    ];

    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }
}
