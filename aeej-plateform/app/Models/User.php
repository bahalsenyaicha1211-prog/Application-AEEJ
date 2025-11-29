<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'matricule', // ajouter pour lier le membre
        'role', // Rôle utilisateur
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relation avec Membre
    public function membre()
    {
        return $this->belongsTo(Membre::class, 'matricule', 'matricule');
    }

    // Accès direct au rôle du membre (optionnel)
    public function posteBureau()
    {
        return $this->membre?->bureau; // retourne le bureau si existant
    }

    public function posteConseil()
    {
        return $this->membre?->conseil; // retourne le conseil si existant
    }
}
