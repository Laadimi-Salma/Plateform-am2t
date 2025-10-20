<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Formation extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_formation';

    protected $fillable = [
        'nomFormation',
        'description',
        'durée',
        'tarif',
        'dateCreation',
        'niveau',
        'image',
        'categorie',
        'nombre_places',
        'certificat',
        'mode',
        'statut'
    ];

    protected $casts = [
        'dateCreation' => 'datetime',
        'certificat' => 'boolean',
        'tarif' => 'decimal:2'
    ];

    // Relations
    public function groupes()
    {
        return $this->hasMany(Group::class, 'formation_id');
    }

    public function modules()
    {
        return $this->hasMany(Module::class, 'formation_id');
    }
}
