<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'ip_address',
    'user_agent',
    'visited_at',
])]
class Visitor extends Model
{
    protected function casts(): array
    {
        return [
            'visited_at' => 'date',
        ];
    }
}

