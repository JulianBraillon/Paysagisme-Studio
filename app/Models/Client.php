<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'clients';
    
    protected $fillable = [
        'nom', 'prenom', 'telephone', 'email', 'adresse', 'role', 'mot_de_passe'
    ];

    protected $hidden = [
        'mot_de_passe', 'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    public function devis()
    {
        return $this->hasMany(Devis::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}