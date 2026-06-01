<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    use HasFactory;

    protected $table = 'stadia';

    protected $fillable = [
        'name', 'city', 'country', 'country_code', 'capacity',
        'matches_count', 'year_opened', 'description', 'image_url'
    ];

    public function matches()
    {
        return $this->hasMany(Play::class);
    }
}
