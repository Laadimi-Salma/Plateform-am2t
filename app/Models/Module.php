<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class, 'formation_id', 'id_formation');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'module_id', 'id_module');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class, 'module_id', 'id_module');
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class, 'module_id', 'id_module');
    }
}
