<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proposition extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_proposition';

    protected $fillable = [
        'type_action',
        'entite_cible',
        'donnees_proposees',
        'propose_par_id',
        'propose_par_nom',
        'valide_par_id',
        'statut',
        'motif_rejet',
        'date_proposition',
        'date_traitement',
        'priorite'
    ];

    protected $casts = [
        'donnees_proposees' => 'json',
        'date_proposition' => 'datetime',
        'date_traitement' => 'datetime'
    ];

    public function proposePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'propose_par_id');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par_id');
    }
}
