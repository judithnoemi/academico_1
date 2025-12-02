<script setup lang="ts">
import { useForm, Link } from '@inertiajs/vue3';

const form = useForm({
  nombre: '',
  hora_inicio: '',
  hora_fin: '',
});

const submit = () => {
  form.post('/turnos', {
    onSuccess: () => form.reset(),
  });
};
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Crear Nuevo Turno</h1>

    <form @submit.prevent="submit" class="space-y-4">

      <!-- Nombre del turno -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Nombre del Turno</label>
        <input
          v-model="form.nombre"
          type="text"
          placeholder="Ej: Turno Mañana"
          class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
      </div>

      <!-- Hora de inicio -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Hora de Inicio</label>
        <input
          v-model="form.hora_inicio"
          type="time"
          class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
      </div>

      <!-- Hora de fin -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Hora de Fin</label>
        <input
          v-model="form.hora_fin"
          type="time"
          class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          required
        />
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
          href="/turnos"
          class="text-blue-600 px-4 py-2 rounded-md border border-blue-600 hover:bg-blue-50 transition-colors"
        >
          Volver
        </Link>
      </div>

    </form>
  </div>
</template>
