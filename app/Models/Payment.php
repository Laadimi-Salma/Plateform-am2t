<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_paiement';

    protected $fillable = [
        'etudiant_id',
        'etudiant_nom',
        'formation_id',
        'formation_nom',
        'montant_total',
        'montant_paye',
        'montant_restant',
        'montant_restant_payable',
        'date_paiement',
        'recu_numero',
        'assistant_id',
        'assistant_nom',
        'commentaire',
        'date_echeance',
        'nombre_tranches',
        'tranche_actuelle',
        'peut_payer_restant'
    ];

    protected $casts = [
        'date_paiement' => 'datetime',
        'date_echeance' => 'date',
        'montant_total' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'montant_restant' => 'decimal:2',
        'montant_restant_payable' => 'decimal:2'
    ];

    // Relations
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id');
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class, 'formation_id');
    }

    public function assistant()
    {
        return $this->belongsTo(User::class, 'assistant_id');
    }
}
