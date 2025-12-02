<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Turno;
use Inertia\Inertia;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return inertia('Carreras/Index', [
    'carreras' => Carrera::with('turno')  // carga la relación Turno
        ->orderBy('nombre')
        ->orderBy('semestre')
        ->orderBy('descripcion')
        ->orderBy('turno_id')
        ->get(),
]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return Inertia::render('Carreras/Create', [
        'turnos' => Turno::all(), // Trae todos los turnos
    ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated =$request-> validate([
            'nombre' => 'required|string|max:100',
            'semestre' => 'required|string|max:50',
            'descripcion' => 'required|string',
            'turno_id' => 'required|exists:turnos,id',
        ]);
     Carrera::create($validated);

    return redirect()->route('carreras.index')
                     ->with('success', 'Carrera creada correctamente.');

    }
    /**
     * Display the specified resource.
     */
    public function show(Carrera $carrera)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carrera $carrera)
    {
            $turnos = Turno::all();

    // Retornamos la vista con Inertia
    return Inertia::render('Carreras/Edit', [
        'carrera' => $carrera,
        'turnos'  => $turnos,
    ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carrera $carrera)
    {
          $validated= $request->validate([
             'nombre' => 'required|string|max:100',
            'semestre' => 'required|string|max:50',
            'descripcion' => 'required|string',
            'turno_id' => 'required|exists:turnos,id',
        ]);

        $carrera->update($validated);

        return redirect()->route('carreras.index')
        ->with('success','Carrera actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carrera $carrera)
    {
                $carrera->delete();
    return redirect()->route('carreras.index')->with('success', 'Carrera eliminado correctamente');
    }
}
