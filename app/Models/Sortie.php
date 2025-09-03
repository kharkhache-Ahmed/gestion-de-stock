<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sortie extends Model
{
    use HasFactory;
    protected $fillable = [
        "article_id",
        "localisation_id",
        "date_de_sortie",
        "quantite_envoyee",
        "employee_id",
        "user_id",
    ];
    public function article()
    {
        return $this->belongsTo(Article::class);
    }
    
    public function localisation()
    {
        return $this->belongsTo(Localisation::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function marche()
    {
        return $this->belongsTo(Marche::class);
    }


}
