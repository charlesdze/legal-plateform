<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LawyerProfile extends Model
{
    protected $fillable = [
        'user_id', 'specialty', 'bio', 'bar_number', 
        'consultation_fee', 'is_available'
    ];

    // Relation : Retour vers l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation : Un avocat a plusieurs rendez-vous via son profil
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'lawyer_id');
    }
}
