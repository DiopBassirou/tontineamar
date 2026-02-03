<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiements extends Model
{
    /** @use HasFactory<\Database\Factories\PaiementsFactory> */
    use HasFactory;
    protected $fillable = [
        'id_tontine',
        'id_utilisateur',
        'montant',
        'periode',
        'date_versement',
        'mode_paiement'
    ];
    
    public function tontines()
    {
        return $this->belongsTo(Tontines::class, 'id_tontine');
    }
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateurs::class, 'id_utilisateur');
    }
}
