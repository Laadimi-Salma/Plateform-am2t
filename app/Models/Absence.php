<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Absence extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'justifiee',
        'justif_fichier',
        'session_id',
        'etudiant_id'
    ];

    protected $casts = [
        'date' => 'date',
        'justifiee' => 'boolean'
    ];
}
