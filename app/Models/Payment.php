<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     * C'est indispensable pour que le Controller puisse créer un paiement.
     */
    protected $fillable = [
        'amount',
        'method',
        'status',
        'user_id',
        'transaction_id', // <--- Ajoute ça ici !
    ];

    /**
     * Relation inverse : Un paiement appartient à un utilisateur.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}