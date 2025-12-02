<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();
             $table->string('nombres');
            $table->string('apellidos');
            $table->string('ci')->unique();
            $table->date('fecha_nac');
            $table->string('procedencia');
            $table->string('tipo_beca');
            $table->string('pocentaje');
            $table->integer('n_expediente');
            $table->string('celular');
            

               // Relaciones
        $table->foreignId('carrera_id')
              ->constrained('carreras')
              ->onDelete('cascade');

        $table->foreignId('turno_id')
              ->constrained('turnos')
              ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
