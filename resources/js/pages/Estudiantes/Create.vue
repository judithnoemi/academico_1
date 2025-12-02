<script setup lang="ts">
import carreras from '@/routes/carreras';
import { useForm, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';

// Recibimos los turnos para el select
const props = defineProps({
  carreras: {  // <- plural
    type: Array,
    default: () => [],
  },
  turnos: {    // opcional, si quieres usar turnos también
    type: Array,
    default: () => [],
  },
});
const form = useForm({
  nombres: '',
  apellidos: '',
  ci: '',
  fecha_nac:'',
  procedencia: '',
  tipo_beca: '',
  pocentaje: '',
  n_expediente: '',
  celular: '',
  carrera_id: '',
  turno_id: '',
});

const submit = () => {
  form.post('/estudiantes', {
    onSuccess: () => form.reset(),
  });
};
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Crear Nuevo Estudiante</h1>

    <form @submit.prevent="submit" class="space-y-4">

      <!-- Nombre del estudiante -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Nombre del Estudiante</label>
        <input
          v-model="form.nombres"
          type="text"
          class="w-64 border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
      </div>

       <!-- Apellidos del estudiante -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Apellidos del Estudiante</label>
        <input
          v-model="form.apellidos"
          type="text"
          class="w-64 border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
      </div>

       <!-- Ci del estudiante -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">C.I. del Estudiante</label>
        <input
          v-model="form.ci"
          type="text"
          class="w-64 border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">C.I. del Estudiante</label>
        <input
          v-model="form.fecha_nac"
          type="date"
          class="w-64 border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
      </div>

      <div>
       <label class="block text-gray-700 font-medium mb-1">Procedencia</label>
        <select
        v-model="form.procedencia"
    class="w-64 border border-gray-300 rounded-md px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    required>
    <option value="" disabled>Seleccione una opción</option>
    <option value="Instituto Técnico ESAE">Instituto Técnico ESAE</option>
    <option value="Instituto Técnico de Educación Comercial Americano">Instituto Técnico de Educación Comercial Americano</option>
       </select>
       </div>

        <div>
       <label class="block text-gray-700 font-medium mb-1">Tipo Beca</label>
        <select
        v-model="form.tipo_beca"
    class="w-64 border border-gray-300 rounded-md px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    required>
    <option value="" disabled>Seleccione una beca</option>
    <option value="Convenio">Convenio</option>
    <option value="Excelencia">Excelencia</option>
       </select>
       </div>

        <div>
       <label class="block text-gray-700 font-medium mb-1">Porcentaje</label>
        <select
        v-model="form.pocentaje"
    class="w-64 border border-gray-300 rounded-md px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    required>
    <option value="" disabled>Seleccione un porcentaje</option>
    <option value="25%">25%</option>
    <option value="50%">50%</option>
    <option value="75%">75%</option>
    <option value="100%">100%</option>
       </select>
       </div>

      <!-- Hora de inicio -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Numero de n_expediente</label>
        <input
          v-model="form.n_expediente"
          type="number"
          class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
      </div>

       <div>
        <label class="block text-gray-700 font-medium mb-1">Celular</label>
        <input
          v-model="form.celular"
          type="text"
          pattern="[0-9]+"
          class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
      </div>

      <div>
  <label class="block text-gray-700 font-medium mb-1">Carrera</label>
  <select
    v-model="form.carrera_id"
    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    required
  >
    <option value="">Seleccione una carrera</option>
    <option 
      v-for="carrera in props.carreras" 
      :key="carrera.id" 
      :value="carrera.id"
    >
      {{ carrera.nombre }}
    </option>
  </select>
</div>

<div>
  <label class="block text-gray-700 font-medium mb-1">Turno</label>
  <select
    v-model="form.turno_id"
    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    required
  >
    <option value="">Seleccione un turno</option>
    <option
      v-for="turno in props.turnos"
      :key="turno.id"
      :value="turno.id"
    >
      {{ turno.nombre }}
    </option>
  </select>
</div>


      <!-- Botones -->
      <div class="flex items-center gap-4 mt-4">
        <button
          type="submit"
          class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors"
        >
          Guardar
        </button>
        <Link
          href="/estudiantes"
          class="text-blue-600 px-4 py-2 rounded-md border border-blue-600 hover:bg-blue-50 transition-colors"
        >
          Volver
        </Link>
      </div>

    </form>
  </div>
</template>
