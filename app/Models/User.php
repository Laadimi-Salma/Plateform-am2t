<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'role',
        'statut'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relations
    public function etudiant(): HasOne
    {
        return $this->hasOne(Etudiant::class);
    }

    public function formateur(): HasOne
    {
        return $this->hasOne(Formateur::class);
    }

    public function propositions(): HasMany
    {
        return $this->hasMany(Proposition::class, 'propose_par_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'assistant_id');
    }

    public function statistiques(): HasMany
    {
        return $this->hasMany(Statistique::class, 'genere_par_id');
    }
    
    // Notifications received by this user (destinataire)
    public function notificationsReceived(): HasMany
    {
        return $this->hasMany(Notification::class, 'destinataire_user_id', 'id');
    }

    // Notifications created/managed by this user (admin)
    public function notificationsManaged(): HasMany
    {
        return $this->hasMany(Notification::class, 'admin_id', 'id');
    }

    // Schedules managed by this user (admin)
    public function managedSchedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'admin_id', 'id');
    }
    
}
