<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalCase extends Model
{
    protected $fillable = ['title', 'client_id', 'lawyer_id', 'appointment_id', 'status'];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function lawyer()
    {
        return $this->belongsTo(LawyerProfile::class, 'lawyer_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // Un dossier contient plusieurs documents
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
