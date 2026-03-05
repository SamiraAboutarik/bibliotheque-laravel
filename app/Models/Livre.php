<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    protected $fillable = ['titre', 'genre', 'prix', 'annee', 'auteur_id'];

    // Un livre appartient à un auteur
    public function auteur()
    {
        return $this->belongsTo(Auteur::class);
    }
}