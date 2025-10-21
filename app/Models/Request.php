<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Request extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_demande';

    protected $fillable = [
        'étudiant_id',
        'type',
        'description',
        'dateDemande',
        'statut',
        'dateTraitement',
        'documentPath',
        'motif_refus'
    ];

    protected $casts = [
        'dateDemande' => 'datetime',
        'dateTraitement' => 'datetime'
    ];

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class, 'étudiant_id');
    }
}
