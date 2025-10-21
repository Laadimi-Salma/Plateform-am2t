<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'etudiant_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'etudiant_id');
    }

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class, 'etudiant_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class, 'étudiant_id');
    }
}
