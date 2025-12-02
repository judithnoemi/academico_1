<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Models\Turno;
use Illuminate\Http\Request;

class TurnoController extends Controller
{
   
    public function index()
    {
     return inertia('Turnos/Index', [
        'turnos' => Turno::orderBy('nombre')
        ->orderBy('hora_inicio')
        ->orderBy('hora_fin')->get()
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Turnos/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated =$request-> validate([
            'nombre' => 'required|string|max:255',
            'hora_inicio' => 'required',
            'hora_fin' => 'required'
        ]);

        Turno::create($validated);

        return redirect()->route('turnos.index')
        ->with('success','Turno creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Turno $turno)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Turno $turno)
    {
              return Inertia::render('Turnos/Edit', [
            'turno' => $turno,
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Turno $turno)
    {
         $validated= $request->validate([
            'nombre' => 'required|string|max:255',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
        ]);

        $turno->update($validated);

        return redirect()->route('turnos.index')
        ->with('success','Turno actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Turno $turno)
    {
        $turno->delete();
    return redirect()->route('turnos.index')->with('success', 'Turno eliminado correctamente');
    }
}
