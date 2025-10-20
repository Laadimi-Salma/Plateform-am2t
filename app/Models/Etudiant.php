<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'email',
        'motDePasse',
        'CIN',
        'telephone',
        'telephone_parent',
        'dateNaissance',
        'ville',
        'statut',
        'dateInscription'
    ];

    protected $casts = [
        'dateNaissance' => 'date',
        'dateInscription' => 'datetime'
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
