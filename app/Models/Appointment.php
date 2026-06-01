<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Appointment extends Model
{
    protected $fillable = [
        'client_id', 'lawyer_id', 'appointment_date', 
        'duration', 'status', 'is_paid', 'client_notes', 'meeting_link'
    ];

    // Formatage automatique des dates
    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function lawyer()
    {
        return $this->belongsTo(LawyerProfile::class, 'lawyer_id');
    }

    // Relation : Un rendez-vous peut mener à la création d'un dossier juridique
    public function legalCase()
    {
        return $this->hasOne(LegalCase::class);
    }
}
