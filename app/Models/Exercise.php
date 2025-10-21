<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'type',
        'tempsLimite',
        'module_id'
    ];

    protected $casts = [
        'tempsLimite' => 'integer'
    ];
}
