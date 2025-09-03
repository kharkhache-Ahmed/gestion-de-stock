<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Localisation;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
    
        $employees = Employee::query();
    
        if (!empty($search)) {
            $employees->where(function($query) use($search){
                $query->where("nom","like","%$search%")
                    ->orWhere("poste","like","%$search%")
                    ->orWhere("email","like","%$search%");
            });
        }
    
        // Paginate and keep search in query string
        $employees = $employees->paginate(10)->appends(['search' => $search]);
    
        return view('employees.index', compact('employees'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $localisations = Localisation::all();
        return view("employees.create",compact("localisations"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $info = $request->validate([
            "nom" => "required|string|max:255",
            "email" => "required|email|unique:employees,email",
            "telephone" => "required|string|regex:/^[0-9]+$/|max:20",
            "poste" => "required|string|max:255",
            "date_embauche" => "required|date",
            "localisation_id" => "required",
        ]);
        Employee::create($info);
        return redirect()->route("employees.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load(['sorties.article', 'sorties.localisation']);
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $localisations = Localisation::all();
        return view("employees.edit",compact("employee","localisations"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $info = $request->validate([
            "nom" => "required|string|max:255",
            "email" => "required|email",
            "telephone" => "required|string|regex:/^[0-9]+$/|max:20",
            "poste" => "required|string|max:255",
            "date_embauche" => "required|date",
            "localisation_id" => "required",
        ]);
        $employee->fill($info)->save();
        return redirect()->route("employees.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route("employees.index");
    }
}
