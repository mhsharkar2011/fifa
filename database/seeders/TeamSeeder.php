<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    public function run()
    {
        $teams = [
            ['name' => 'Argentina', 'country_code' => 'ARG', 'flag_emoji' => '🇦🇷', 'group_name' => 'A', 'fifa_ranking' => '1', 'points' => 0, 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0],
            ['name' => 'Brazil', 'country_code' => 'BRA', 'flag_emoji' => '🇧🇷', 'group_name' => 'B', 'fifa_ranking' => '2', 'points' => 0, 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0],
            ['name' => 'France', 'country_code' => 'FRA', 'flag_emoji' => '🇫🇷', 'group_name' => 'C', 'fifa_ranking' => '3', 'points' => 0, 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0],
            ['name' => 'England', 'country_code' => 'ENG', 'flag_emoji' => '🏴󠁧󠁢󠁥󠁮󠁧󠁿', 'group_name' => 'D', 'fifa_ranking' => '4', 'points' => 0, 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0],
            ['name' => 'Spain', 'country_code' => 'ESP', 'flag_emoji' => '🇪🇸', 'group_name' => 'E', 'fifa_ranking' => '5', 'points' => 0, 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0],
            ['name' => 'Germany', 'country_code' => 'GER', 'flag_emoji' => '🇩🇪', 'group_name' => 'F', 'fifa_ranking' => '6', 'points' => 0, 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0],
            ['name' => 'USA', 'country_code' => 'USA', 'flag_emoji' => '🇺🇸', 'group_name' => 'G', 'fifa_ranking' => '11', 'points' => 0, 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0],
            ['name' => 'Mexico', 'country_code' => 'MEX', 'flag_emoji' => '🇲🇽', 'group_name' => 'H', 'fifa_ranking' => '12', 'points' => 0, 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }
    }
}
