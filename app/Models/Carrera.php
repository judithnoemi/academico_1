<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    /** @use HasFactory<\Database\Factories\CarreraFactory> */
    use HasFactory;
      protected $fillable = ['nombre', 'semestre', 'descripcion', 'turno_id'];

       // Relación con Turno
    public function turno()
    {
        return $this->belongsTo(Turno::class);
    }

    // Relación con Carrera
    public function carrera()
    {
        return $this->belongsTo(Carrera::class);
    }

    

     public function estudiantes() {
        return $this->hasMany(Estudiante::class);
    }
}
