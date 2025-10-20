<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_module';

    protected $fillable = [
        'nomModule',
        'description',
        'durée',
        'formation_id',
        'ordre',
        'supports',
        'statut'
    ];

    // Relations
    public function formation()
    {
        return $this->belongsTo(Formation::class, 'formation_id', 'id_formation');
    }
}
