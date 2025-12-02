<script setup lang="ts">
import { useForm, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';

// Recibimos la carrera existente y los turnos
const props = defineProps({
  carrera: {
    type: Object,
    required: true,
  },
  turnos: {
    type: Array,
    default: () => [],
  },
});

// Inicializamos el formulario con los valores existentes
const form = useForm({
  nombre: props.carrera.nombre,
  semestre: props.carrera.semestre,
  descripcion: props.carrera.descripcion,
  turno_id: props.carrera.turno_id,
});

// Función para actualizar la carrera
const submit = () => {
  form.put(`/carreras/${props.carrera.id}`, {
    onSuccess: () => {
      alert('Carrera actualizada correctamente');
    },
    onError: (errors) => {
      console.log(errors);
      alert('Error al actualizar la carrera');
    },
  });
};
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Editar Carrera</h1>

    <form @submit.prevent="submit" class="space-y-4">

      <!-- Nombre -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Nombre</label>
        <input v-model="form.nombre" type="text" placeholder="Ej: Ingeniería" class="w-full border rounded-md px-4 py-2" required />
      </div>

      <!-- Semestre -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Semestre</label>
        <input v-model="form.semestre" type="text" placeholder="Ej: 1" class="w-full border rounded-md px-4 py-2" required />
      </div>

      <!-- Descripción -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Descripción</label>
        <textarea v-model="form.descripcion" placeholder="Descripción de la carrera" class="w-full border rounded-md px-4 py-2" rows="3"></textarea>
      </div>

      <!-- Turno -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Turno</label>
        <select v-model="form.turno_id" class="w-full border rounded-md px-4 py-2" required>
          <option value="">Selecciona un turno</option>
          <option v-for="turno in props.turnos" :key="turno.id" :value="turno.id">
            {{ turno.nombre }}
          </option>
        </select>
      </div>

      <!-- Botones -->
      <div class="flex items-center gap-4 mt-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
          Guardar cambios
        </button>
        <Link href="/carreras" class="text-blue-600 px-4 py-2 rounded-md border border-blue-600 hover:bg-blue-50 transition-colors">
          Volver
        </Link>
      </div>

    </form>
  </div>
</template>
