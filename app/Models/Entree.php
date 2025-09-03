<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entree extends Model
{
    use HasFactory;
    protected $fillable = [
        "quantite_reçue",
        "date_de_reçue",
        "article_id",
        "localisation_id"
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function localisation()
    {
        return $this->belongsTo(Localisation::class);
    }

    public function marche()
    {
        return $this->belongsTo(Marche::class);
    }


}
