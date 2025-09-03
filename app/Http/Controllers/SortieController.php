<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Employee;
use App\Models\Localisation;
use Illuminate\Http\Request;
use App\Http\Requests\SortieRequest;
use App\Models\Sortie;
use Illuminate\Support\Facades\Auth;

class SortieController extends Controller
{
    public function create(){
        $articles = Article::all();
        $localisations = Localisation::all();
        $employees = Employee::all();
        return view("sortie.create",compact("articles","localisations","employees"));
    }
    public function store(SortieRequest $request){
        $values = $request->validated();
        $values["user_id"] = $request->user()->id;
        
        // Get the article to update its quantity
        $article = Article::find($values["article_id"]);

        if ($article->quantite_disponible < $values["quantite_envoyee"]){
            return back()->withErrors(['quantite_envoyee' => 'Quantité insuffisante en stock.']);
        }

        $article->quantite_disponible -= $values["quantite_envoyee"];
        $article->save();

        Sortie::create($values);
        return redirect()->route("articles.index") ;
    }
}
