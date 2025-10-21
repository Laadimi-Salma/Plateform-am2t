<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ResourceModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'type',
        'fichier',
        'dateUpload',
        'module_id'
    ];

    protected $casts = [
        'dateUpload' => 'datetime'
    ];
}
