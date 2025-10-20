<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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

    // Relations
    public function student()
    {
        return $this->belongsTo(Student::class, 'étudiant_id', 'id_étudiant');
    }
}
