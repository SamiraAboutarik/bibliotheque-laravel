<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auteur extends Model
{
    protected $fillable = ['nom', 'prenom', 'nationalite'];

    // Un auteur a plusieurs livres
    public function livres()
    {
        return $this->hasMany(Livre::class);
    }
}