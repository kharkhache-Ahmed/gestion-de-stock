<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;
    protected $fillable = [
        "nom",
        "reference",
        "nombre_de_serie",
        "date_d_achat",
        "marque",
        "model",
        "prix_d_achat",
        "marche_id",
        "categorie_id",
        "image",
    ];

    public function entrees()
    {
        return $this->hasMany(Entree::class);
    }

    public function sorties()
    {
        return $this->hasMany(Sortie::class);
    }

    public function latestEntree()
    {
        return $this->hasOne(Entree::class)->latestOfMany();
    }

    public function localisations()
    {
        return $this->hasManyThrough(
            Localisation::class,
            Entree::class,
            'article_id',     // Foreign key on entrees table
            'id',             // Foreign key on localisations table
            'id',             // Local key on articles table
            'localisation_id' // Local key on entrees table
        )->distinct();
    }
    public function marche()
    {
        return $this->belongsTo(Marche::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
}
