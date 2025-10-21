<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'formation_id', 'id_formation');
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class, 'formation_id', 'id_formation');
    }
}
