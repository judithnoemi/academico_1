<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombres', 
        'apellidos', 
        'ci', 
        'fecha_nac',
        'procedencia',
         'tipo_beca', 
         'pocentaje',
        'n_expediente', 
        'celular', 
        'carrera_id', 
        'turno_id'
    ];

    // Relación con Carrera
    public function carrera() {
        return $this->belongsTo(Carrera::class);
    }

    // Relación con Turno
    public function turno() {
        return $this->belongsTo(Turno::class);
    }

    // Relación con Inscripciones
    public function inscripciones() {
        return $this->hasMany(Inscripcion::class);
    }
}
