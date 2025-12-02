<script setup lang="ts">
import estudiantes from '@/routes/estudiantes';
import { useForm, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';

// Recibimos los turnos para el select
const props = defineProps({
  estudiantes: {
    type: Array,
    default: () => [],
  },
});

const form = useForm({
  estudiante_id: '',
  gestion: '',
  fecha_iscripcion: '',
  estado: '',
  observaciones:''
});

const submit = () => {
  form.post('/inscripciones', {
    onSuccess: () => form.reset(),
  });
};
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Crear Nueva Carrera</h1>

    <form @submit.prevent="submit" class="space-y-4">

         <div>
        <label class="block text-gray-700 font-medium mb-1">Estudiante</label>
        <select v-model="form.estudiante_id" class="w-full border rounded-md px-4 py-2" required>
          <option value="">Selecciona un turno</option>
          <option v-for="estudiante in props.estudiantes" :key="estudiante.id" :value="estudiante.id">
            {{ estudiantes.nombre }}
          </option>
        </select>
      </div>

      <!-- Nombre -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Nombre</label>
        <input v-model="form.gestion" type="text" placeholder="Ej: Ingeniería" class="w-full border rounded-md px-4 py-2" required />
      </div>

      <!-- Semestre -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Semestre</label>
        <input v-model="form.fecha_iscripcion" type="text" placeholder="Ej: 1" class="w-full border rounded-md px-4 py-2" required />
      </div>

      <!-- Descripción -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Descripción</label>
        <input  v-model="form.fecha_iscripcion" type="text" placeholder="Descripción de la carrera" class="w-full border rounded-md px-4 py-2" rows="3"></input>
      </div>
 <div>
        <label class="block text-gray-700 font-medium mb-1">Descripción</label>
        <input  v-model="form.estado" type="text" placeholder="Descripción de la carrera" class="w-full border rounded-md px-4 py-2" rows="3"></input>
      </div>
 <div>
        <label class="block text-gray-700 font-medium mb-1">Descripción</label>
        <input  v-model="form.observaciones" type="text" placeholder="Descripción de la carrera" class="w-full border rounded-md px-4 py-2" rows="3"></input>
      </div>

      <!-- Turno -->
     
      <!-- Botones -->
      <div class="flex items-center gap-4 mt-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
          Guardar
        </button>
        <Link href="/inscripciones" class="text-blue-600 px-4 py-2 rounded-md border border-blue-600 hover:bg-blue-50 transition-colors">
          Volver
        </Link>
      </div>

    </form>
  </div>
</template>
