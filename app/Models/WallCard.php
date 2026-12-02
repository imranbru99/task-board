<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WallCard extends Model
{
    protected $table = 'wall_cards';

    protected $fillable = ['card', 'column', 'owner', 'note'];

    protected $casts = [];
}
