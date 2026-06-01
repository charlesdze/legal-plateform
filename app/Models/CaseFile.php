<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'title',
        'description',
        'user_id',
        'client_id',
        'status',
    ];

    // Relation vers l'Avocat
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation vers le Client
    public function client() {
        return $this->belongsTo(User::class, 'client_id');
    }
}