<script setup lang="ts">
import { useForm, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';

const props = defineProps({
  estudiante: {
    type: Object,
    required: true,
  },
  carreras: {
    type: Array,
    default: () => [],
  },
  turnos: {
    type: Array,
    default: () => [],
  },
});

// Inicializamos el formulario con valores existentes
const form = useForm({
  nombres: props.estudiante.nombres,
  apellidos: props.estudiante.apellidos,
  ci: props.estudiante.ci,
  fecha_nac: props.estudiante.fecha_nac,
  procedencia: props.estudiante.procedencia,
  tipo_beca: props.estudiante.tipo_beca,
  pocentaje: props.estudiante.pocentaje ,
  n_expediente: props.estudiante.n_expediente,
  celular: props.estudiante.celular,
  carrera_id: props.estudiante.carrera_id,
  turno_id: props.estudiante.turno_id,
});

// Función para actualizar el estudiante
const submit = () => {
  form.put(`/estudiantes/${props.estudiante.id}`, {
    onSuccess: () => {
      alert('Estudiante actualizado correctamente');
    },
    onError: (errors) => {
      console.log(errors);
      alert('Error al actualizar el estudiante');
    },
  });
};
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Editar Estudiante</h1>

    <form @submit.prevent="submit" class="space-y-4">
      <!-- Nombres -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Nombres</label>
        <input v-model="form.nombres" type="text" placeholder="Ej: Juan" class="w-full border rounded-md px-4 py-2" required/>
      </div>

      <!-- Apellidos -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Apellidos</label>
        <input v-model="form.apellidos" type="text" placeholder="Ej: Pérez" class="w-full border rounded-md px-4 py-2" required/>
      </div>

      <!-- C.I. -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">C.I.</label>
        <input v-model="form.ci" type="text" placeholder="Ej: 12345678" class="w-full border rounded-md px-4 py-2" required/>
      </div>

      <!-- Fecha de nacimiento -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Fecha de Nacimiento</label>
        <input v-model="form.fecha_nac" type="date" class="w-full border rounded-md px-4 py-2" required/>
      </div>

      <!-- Procedencia -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Procedencia</label>
        <select v-model="form.procedencia" class="w-full border rounded-md px-4 py-2" required>
          <option value="" disabled>Seleccione una opción</option>
          <option value="Instituto Técnico ESAE">Instituto Técnico ESAE</option>
          <option value="Instituto Técnico de Educación Comercial Americano">
            Instituto Técnico de Educación Comercial Americano
          </option>
        </select>
      </div>

      <!-- Tipo de beca -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Tipo Beca</label>
        <select v-model="form.tipo_beca" class="w-full border rounded-md px-4 py-2" required>
          <option value="" disabled>Seleccione una beca</option>
          <option value="Convenio">Convenio</option>
          <option value="Excelencia">Excelencia</option>
        </select>
      </div>

      <!-- Pocentaje -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Pocentaje</label>
        <select v-model="form.pocentaje" class="w-full border rounded-md px-4 py-2" required>
          <option value="" disabled>Seleccione un porcentaje</option>
          <option value="25%">25%</option>
          <option value="50%">50%</option>
          <option value="75%">75%</option>
          <option value="100%">100%</option>
        </select>
      </div>

      <!-- Número de expediente -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Número de Expediente</label>
        <input v-model="form.n_expediente" type="number" class="w-full border rounded-md px-4 py-2" required/>
      </div>

      <!-- Celular -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Celular</label>
        <input v-model="form.celular" type="text" pattern="[0-9]+" class="w-full border rounded-md px-4 py-2" required/>
      </div>

      <!-- Carrera -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Carrera</label>
        <select v-model="form.carrera_id" class="w-full border rounded-md px-4 py-2" required>
          <option value="" disabled>Seleccione una carrera</option>
          <option v-for="carrera in props.carreras" :key="carrera.id" :value="carrera.id">
            {{ carrera.nombre }}
          </option>
        </select>
      </div>

      <!-- Turno -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Turno</label>
        <select v-model="form.turno_id" class="w-full border rounded-md px-4 py-2" required>
          <option value="" disabled>Seleccione un turno</option>
          <option v-for="turno in props.turnos" :key="turno.id" :value="turno.id">
            {{ turno.nombre }}
          </option>
        </select>
      </div>

      <!-- Botones -->
      <div class="flex items-center gap-4 mt-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
          Guardar
        </button>
        <Link href="/estudiantes" class="text-blue-600 px-4 py-2 rounded-md border border-blue-600 hover:bg-blue-50 transition-colors">
          Volver
        </Link>
      </div>
    </form>
  </div>
</template>
