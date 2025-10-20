<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_notification';

    protected $fillable = [
        'destinataire_id',
        'typeDestinataire',
        'titre',
        'message',
        'dateEnvoi',
        'lu',
        'priorité',
        'type_notification'
    ];

    protected $casts = [
        'dateEnvoi' => 'datetime',
        'lu' => 'boolean'
    ];
}
