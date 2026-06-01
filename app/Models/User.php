<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    // Relation : Un utilisateur peut avoir UN SEUL profil avocat (si role == 'lawyer')
    public function lawyerProfile()
    {
        return $this->hasOne(LawyerProfile::class);
    }

    // Relation : Un utilisateur (client) a plusieurs rendez-vous
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'client_id');
    }

    // Helper pour vérifier rapidement le rôle
    public function isLawyer()
    {
        return $this->role === 'lawyer';
    }
    public function payments()
{
    return $this->hasMany(Payment::class);
}
}