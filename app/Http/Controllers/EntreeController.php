<?php

namespace App\Http\Controllers;

use App\Http\Requests\EntreeRequest;
use App\Models\Article;
use App\Models\Entree;
use App\Models\Localisation;
use Illuminate\Http\Request;

class EntreeController extends Controller
{
    public function create(){
        $articles = Article::all();
        $localisations = Localisation::all();
        return view("entree.create",compact("articles","localisations"));
    }
    public function store(EntreeRequest $request){
        $values = $request->validated();
        $article = Article::find($values["article_id"]);
        $article->quantite_disponible += $values["quantite_reçue"];
        $article->save();
        Entree::create($values);
        return redirect()->route("articles.index");
    }
}
