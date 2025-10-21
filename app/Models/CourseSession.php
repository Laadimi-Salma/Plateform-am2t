<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'duree',
        'salle',
        'module_id'
    ];

    protected $casts = [
        'duree' => 'integer'
    ];
}
