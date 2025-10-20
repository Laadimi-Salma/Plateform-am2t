<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Schedule extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_schedule';

    protected $fillable = [
        'module_id',
        'jour',
        'heureDebut',
        'heureFin',
        'salle',
        'semestre',
        'statut'
    ];

    protected $casts = [
        'heureDebut' => 'datetime:H:i',
        'heureFin' => 'datetime:H:i'
    ];
}
