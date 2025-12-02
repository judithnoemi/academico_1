<?php

namespace App\Http\Controllers;
use App\Models\Carrera;
use App\Models\Turno;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('Estudiantes/Index',[
            'estudiantes' => Estudiante::with('turno','carrera')
            ->orderBy('nombres')
            ->orderBy('apellidos')
            ->orderBy('ci')
            ->orderBy('fecha_nac')
            ->orderBy('procedencia')
            ->orderBy('tipo_beca')
            ->orderBy('pocentaje') 
            ->orderBy('n_expediente')
            ->orderBy('celular')
            ->orderBy('carrera_id')
            ->orderBy('turno_id')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $carreras = Carrera::all();
        $turnos = Turno::all();

        return Inertia::render('Estudiantes/Create', [
            'carreras' => $carreras,
            'turnos' => $turnos,
        ]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated =$request-> validate([
           'nombres' => 'required|string|max:50',
           'apellidos' => 'required|string|max:50',
           'ci' => 'required|string|max:20|unique:estudiantes,ci', 
           'fecha_nac' => 'required|date',
           'procedencia' => 'required|string|max:50',
           'tipo_beca' => 'required|string|max:50',
           'pocentaje' => 'required|string|max:50', 
           'n_expediente' => 'required|integer',
           'celular' => 'required|string|max:50',
           'carrera_id' => 'required|exists:carreras,id',
           'turno_id' => 'required|exists:turnos,id',
        ]);
        Estudiante::create($validated);

        return redirect()->route( 'estudiantes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Estudiante $estudiante)
    {
        // ...
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Estudiante $estudiante)
    {
        $turnos = Turno::all();
        $carreras = Carrera::all();

        return Inertia::render('Estudiantes/Edit', [
            // ESTA ES LA CORRECCIÓN CLAVE: El nombre de la propiedad debe ser 'estudiante' (singular)
            'estudiante' => $estudiante, 
            'turnos'     => $turnos,
            'carreras'   => $carreras,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        $validated =$request-> validate([
            'nombres' => 'required|string|max:50',
            'apellidos' => 'required|string|max:50',
            // Asegura que CI sea único, ignorando el registro actual
            'ci' => 'required|string|max:20|unique:estudiantes,ci,' . $estudiante->id, 
            'fecha_nac' => 'required|date',
            'procedencia' => 'required|string|max:50',
            'tipo_beca' => 'required|string|max:50',
            'pocentaje' => 'required|string|max:50', 
            'n_expediente' => 'required|integer',
            'celular' => 'required|string|max:50', 
            'carrera_id' => 'required|exists:carreras,id',
            'turno_id' => 'required|exists:turnos,id',
        ]);

        $estudiante->update($validated);
        return redirect()->route('estudiantes.index')
        ->with('success', 'Estudiante actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        return redirect()->route('estudiantes.index')->with('success','Estudiante eliminado correctamente');
    }
}