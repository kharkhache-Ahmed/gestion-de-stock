<?php

namespace App\Http\Controllers;

use App\Http\Requests\MarcheRequest;
use App\Models\Marche;
use Illuminate\Http\Request;

class MarcheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $marches = Marche::all();
        return view("marches.index",compact("marches"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("marches.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MarcheRequest $request)
    {
        $values = $request->all();
        Marche::create($values);
        return redirect()->route("marches.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Marche $march)
    {
        return view("marches.show",compact("march"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marche $march)
    {
        return view("marches.edit",compact("march"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Marche $march)
    {
        $info = $request->validate([
            "nom" => "required",
            "reference" => "required",
            "date_signature" => "required|date",
            "date_debut" => "required|date",
            "date_fin" => "required|date",
        ]);
        $march->fill($info)->save();
        return redirect()->route("marches.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marche $march)
    {
        $march->delete();
        return redirect()->route("marches.index");
    }
}
