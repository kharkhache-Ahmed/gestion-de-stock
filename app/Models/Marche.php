<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marche extends Model
{
    use HasFactory;

    protected $fillable = [
        "nom",
        "reference",
        "date_signature",
        "date_debut",
        "date_fin",
    ];

    // Add this:
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
