<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Models\Estudiante;
use App\Models\Inscripcion;
use Illuminate\Http\Request;

class InscripcionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('Inscripciones/Index',[
            'inscripciones' => Inscripcion::with('estudiante' )
                // Aseguramos que solo se carga la columna 'name' de la relación estudiante
               
            ->orderBy('estudiante_id')
            ->orderBy('gestion')
            ->orderBy('fecha_inscripcion')
            ->orderBy('estado')
            ->orderBy('observaciones')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $estudiantes = Estudiante::all();

        return Inertia::render('Inscripciones/Create', [
            'estudiantes' => $estudiantes,
            
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $validated =$request-> validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'gestion' => 'required|string|max:20',
            'fecha_inscripcion' => 'required|date',
            'estado' => 'required|string|max:50',
            'observaciones' => 'required'
        ]);

        Inscripcion::create($validated);

        return redirect()->route('inscripciones.index')
        ->with('success','Inscripcion creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Inscripcion $inscripcion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inscripcion $inscripcion)
    {
        
        $estudiantes = Estudiante::all();

        return Inertia::render('Estudiantes/Edit', [
            // ESTA ES LA CORRECCIÓN CLAVE: El nombre de la propiedad debe ser 'estudiante' (singular)
           'inscipciones' => $inscripcion,
            'estudiantes' => $estudiantes, 
            
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inscripcion $inscripcion)
    {
        $validated= $request->validate([

        
           'estudiante_id' => 'required|exists:estudiantes,id',
             'gestion' => 'required|string|max:20',
             'fecha_inscripcion' => 'required|date',
             'estado' => 'required|string|max:50',
             'observaciones' => 'required',
        ]);

        $inscripcion->update($validated);

        return redirect()->route('inscripciones.index')
        ->with('success', 'Inscripcion actualizasa');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inscripcion $inscripcion)
    {
          $inscripcion->delete();
        return redirect()->route('inscripciones.index')->with('success', 'Inscripcion eliminada correctamente');
    }
}