<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    /** @use HasFactory<\Database\Factories\InscripcionFactory> */
    use HasFactory;

    // CORRECCIÓN CLAVE: Especifica el nombre correcto de la tabla (soluciona el error SQL anterior).
    protected $table = 'inscripciones';

    // Si tu tabla no usa las columnas 'created_at' y 'updated_at', descomenta la siguiente línea:
    // public $timestamps = false; 

    // Se actualizó y se corrigió el posible error de escritura en 'fecha_inscripcion'
    protected $fillable = ['gestion', 'fecha_inscripcion', 'estado', 'observaciones', 'estudiante_id']; 

    /**
     * Define la relación inversa con el estudiante.
     */
    public function estudiante() {
        return $this->belongsTo(Estudiante::class);
    }

    // Agrega otras relaciones (ej. con Materia, etc.) si existen.
}