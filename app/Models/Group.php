<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Group extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_groupe';

    protected $fillable = [
        'nomGroupe',
        'formation_id',
        'capacitéMax',
        'dateCreation',
        'salle_principale',
        'statut'
    ];

    protected $casts = [
        'dateCreation' => 'datetime'
    ];

    // Relations
    public function formation()
    {
        return $this->belongsTo(Formation::class, 'formation_id', 'id_formation');
    }
}
