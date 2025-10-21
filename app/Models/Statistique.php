<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Statistique extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_rapport';

    protected $fillable = [
        'type_rapport',
        'periode_debut',
        'periode_fin',
        'nbEtudiants',
        'nbNouveauxEtudiants',
        'nbEtudiantsActifs',
        'nbEtudiantsDiplomes',
        'nbFormateurs',
        'nbFormations',
        'nbGroupes',
        'nbExamens',
        'tauxPresence',
        'tauxAbsence',
        'moyenneGenerale',
        'revenus',
        'paiementsEnAttente',
        'paiementsRecus',
        'tauxRecouvrement',
        'date_generation',
        'genere_par_id',
        'genere_par_nom',
        'fichier_excel_path',
        'statut'
    ];

    protected $casts = [
        'periode_debut' => 'date',
        'periode_fin' => 'date',
        'date_generation' => 'datetime',
        'tauxPresence' => 'decimal:2',
        'tauxAbsence' => 'decimal:2',
        'moyenneGenerale' => 'decimal:2',
        'revenus' => 'decimal:2',
        'paiementsEnAttente' => 'decimal:2',
        'paiementsRecus' => 'decimal:2',
        'tauxRecouvrement' => 'decimal:2'
    ];

    public function generePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'genere_par_id');
    }
}
