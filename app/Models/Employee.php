<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = [
        "nom",
        "email",
        "telephone",
        "poste",
        "date_embauche",
        "localisation_id",
    ];
    public function sorties()
    {
        return $this->hasMany(Sortie::class);
    }

}
