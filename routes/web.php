<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EntreeController;
use App\Http\Controllers\MarcheController;
use App\Http\Controllers\SortieController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CategorieController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(["auth","admin"])->group(function(){
    Route::get('/export-articles-excel', [ArticleController::class, 'exportExcel'])
    ->name("articles.exportExcel");
    
    Route::get('/export-articles-pdf', [ArticleController::class, 'exportPdf'])
    ->name("articles.exportPdf");

    Route::resource("employees",EmployeeController::class);
    
    Route::resource("marches",MarcheController::class);

    Route::resource('categories',CategorieController::class);
});

Route::get('/dashboard',[ArticleController::class,"dashboard"])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource("articles",ArticleController::class);
    
    Route::get("/entree",[EntreeController::class,"create"])
    ->name("entree.create");
    Route::post("/entree",[EntreeController::class,"store"])
    ->name("entree.store");
    
    Route::get("/sortie",[SortieController::class,"create"])
    ->name("sortie.create");
    Route::post("/sortie",[SortieController::class,"store"])
    ->name("sortie.store");
});

require __DIR__.'/auth.php';
