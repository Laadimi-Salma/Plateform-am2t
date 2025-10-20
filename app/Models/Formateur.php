<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Formateur extends Model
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
        'specialite',
        'experience',
        'dateEmbauche',
        'salaire',
        'statut'
    ];

    protected $casts = [
        'dateEmbauche' => 'date',
        'email_verified_at' => 'datetime',
        'salaire' => 'decimal:2'
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
