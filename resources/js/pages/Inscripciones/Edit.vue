<script setup lang="ts">
import { useForm, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';

// Recibimos el turno desde Laravel
const props = defineProps({
  turno: {
    type: Object,
    required: true,
  },
});

// Inicializamos el formulario con los datos existentes
const form = useForm({
  nombre: props.turno.nombre,
  hora_inicio: props.turno.hora_inicio,
  hora_fin: props.turno.hora_fin,
});

// Función para actualizar el turno
const submit = () => {
  form.put(`/turnos/${props.turno.id}`, {
    onSuccess: () => {
      alert('Turno actualizado correctamente');
    },
  });
};
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Editar Turno</h1>

    <form @submit.prevent="submit" class="space-y-4">

      <div>
        <label class="block text-gray-700 font-medium mb-1">Nombre del Turno</label>
        <input v-model="form.nombre" type="text" class="w-full border rounded-md px-4 py-2" required />
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Hora de Inicio</label>
        <input v-model="form.hora_inicio" type="time" class="w-full border rounded-md px-4 py-2" required />
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Hora de Fin</label>
        <input v-model="form.hora_fin" type="time" class="w-full border rounded-md px-4 py-2" required />
      </div>

      <div class="flex items-center gap-4 mt-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Guardar cambios</button>
        <Link href="/turnos" class="text-blue-600 px-4 py-2 border border-blue-600 rounded-md hover:bg-blue-50">Volver</Link>
      </div>

    </form>
  </div>
</template>
