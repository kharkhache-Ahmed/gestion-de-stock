<?php

namespace App\Http\Controllers;

use App\Models\Entree;
use App\Models\Marche;
use App\Models\Sortie;
use App\Models\Article;
use App\Models\Employee;
use App\Models\Categorie;
use App\Models\Localisation;
use Illuminate\Http\Request;
use App\Exports\ArticleExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Requests\UpdateRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\ArticleRequest;

class ArticleController extends Controller
{
    /**
    * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $categorieFilter = $request->categorie;
    
        $articles = Article::query();

        if (!empty($search)) {
            $articles->where(function ($query) use ($search) {
                $query->where('nom', 'like', "%$search%")
                    ->orWhere('reference', 'like', "%$search%")
                    ->orWhere('nombre_de_serie', 'like', "%$search%")
                    ->orWhere('marque', 'like', "%$search%");
            });
        }
    
        if (!empty($categorieFilter)) {
            $articles->where('categorie_id', $categorieFilter);
        }
    
        $articles = $articles->paginate(6)->appends([
            'search' => $search,
            'categorie' => $categorieFilter,
        ]);
    
        $categories = Categorie::all();
    
        return view("article.index", compact("articles", "categories", "search", "categorieFilter"));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $marches = Marche::all();
        $categories = Categorie::all();
        return view("article.create",compact("marches","categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArticleRequest $request)
    {
        $values = $request->validated();
        
        if ($request->hasFile('image')) {
            $values['image'] = $request->file('image')->store('articles', 'public');
        } else {
            $values['image'] = 'articles/default.png';
        }

        Article::create($values);

        return redirect()->route('articles.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        $sorties = Sortie::where('article_id', $article->id)
        ->with(['localisation', 'employee', 'user'])
        ->get();

        return view("article.show", compact("article","sorties"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $marches = Marche::all();
        return view("article.edit",compact("article","marches"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Article $article)
    {
        $values = $request->validated();
        if(!empty($values["image"])){
            $values["image"] = $request->file("image")->store("articles","public");
        }
        $article->fill($values)->save();
        return redirect()->route("articles.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route("articles.index");
    }

    public function exportExcel()
    {
        return Excel::download(new ArticleExport, 'articles.xlsx');
        return redirect()->route("articles.index");
    }
    
    public function exportPdf()
    {
        $articles = Article::with([
            'entrees.localisation', 
            'entrees.marche', 
            'sorties.localisation', 
            'sorties.employee', 
            'sorties.marche'
        ])->get();
    
        return Pdf::loadView('article.exportPdf', compact('articles'))
            ->download('articles.pdf');
    }

    public function dashboard(){
        $articles = Article::latest()->limit(3)->get();

        $totalArticles = Article::count();

        $totalEmployees = Employee::count();

        // last entry articles :
        $lastArticles = Article::whereHas('entrees')
            ->with(['entrees' => function ($query) {
                $query->latest(); // order entrees by created_at
            }])
            ->join('entrees', 'articles.id', '=', 'entrees.article_id')
            ->orderBy('entrees.created_at', 'desc')
            ->select('articles.*')
            ->distinct()
            ->take(3)
            ->get();
        
        $lastSortieArticles = Article::whereHas('sorties')
            ->with(['sorties' => function ($query) {
                $query->latest(); // Most recent sortie per article
            }])
            ->join('sorties', 'articles.id', '=', 'sorties.article_id')
            ->orderBy('sorties.created_at', 'desc')
            ->select('articles.*')
            ->distinct()
            ->take(3)
            ->get();

            

        return view('dashboard',compact([
            "articles",
            "totalArticles",
            "totalEmployees",
            "lastArticles",
            "lastSortieArticles",
        ]));
    }
}
