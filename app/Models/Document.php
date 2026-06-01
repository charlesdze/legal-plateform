<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['legal_case_id', 'user_id', 'title', 'file_path', 'file_type'];

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class);
    }

    // L'utilisateur qui a uploadé le document
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
