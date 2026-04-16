<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    public function index()
{
    $carreras = Carrera::with('students')->get(); 
    return view('carreras.index', compact('carreras'));
}

    public function create()
    {
        return view('carreras.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required'
        ]);

        Carrera::create($request->all());

        return redirect()->route('carreras.index')
            ->with('success', 'Carrera creada');
    }

   
    public function edit(Carrera $carrera)
    {
        return view('carreras.edit', compact('carrera'));
    }

    
    public function update(Request $request, Carrera $carrera)
    {
        $request->validate([
            'nombre' => 'required'
        ]);

        $carrera->update($request->all());

        return redirect()->route('carreras.index')
            ->with('success', 'Carrera actualizada');
    }

    public function destroy(Carrera $carrera)
    {
        $carrera->delete();

        return redirect()->route('carreras.index')
            ->with('success', 'Eliminada');
    }
    public function show(Carrera $carrera)
{
    $carrera->load('students');

    return view('carreras.show', compact('carrera'));
}
}