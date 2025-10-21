<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class, 'formation_id', 'id_formation');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Etudiant::class, 'group_id');
    }
}
