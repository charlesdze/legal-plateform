<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'case_file_id',
        'client_id',
        'amount',
        'status',
        'paid_at'
    ];

    /**
     * Les types de données à convertir automatiquement.
     * On s'assure que paid_at est une instance de Carbon (Date) 
     * et que amount est traité comme un nombre décimal.
     */
    protected $casts = [
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    /**
     * Relation : La facture appartient à un dossier spécifique.
     */
    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    /**
     * Relation : La facture appartient à un client (User).
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Scope : Pour récupérer facilement les factures impayées.
     * Utilisation : Invoice::unpaid()->get();
     */
    public function scopeUnpaid($query)
    {
        return $query->where('status', 'impayée');
    }

    /**
     * Scope : Pour récupérer facilement les factures payées.
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'payée');
    }

    /**
     * Helper : Vérifie si la facture est déjà réglée.
     */
    public function isPaid(): bool
    {
        return $this->status === 'payée';
    }
}