<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country_code',
        'flag_emoji',
        'group_name',
        'points',
        'played',
        'won',
        'drawn',
        'lost',
        'goals_for',
        'goals_against',
        'fifa_ranking',
        'logo'
    ];

    protected $casts = [
        'points' => 'integer',
        'played' => 'integer',
        'won' => 'integer',
        'drawn' => 'integer',
        'lost' => 'integer',
        'goals_for' => 'integer',
        'goals_against' => 'integer',
    ];

    public function homeMatches()
    {
        return $this->hasMany(Play::class, 'home_team_id');
    }

    public function awayMatches()
    {
        return $this->hasMany(Play::class, 'away_team_id');
    }

    public function getGoalDifferenceAttribute()
    {
        return $this->goals_for - $this->goals_against;
    }
}
