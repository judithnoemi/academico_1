<script setup lang="ts">
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import inscripciones from '@/routes/inscripciones';



const props = defineProps({
  inscripciones: {
    type: Array,
    default: () => [],
  },
});

// Función de confirmación para eliminar


// Breadcrumbs para esta página
const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Menuuu', href: '/dashboard' },
 
];
</script>

<template>
  <Head title="Inscripciones" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex flex-col gap-4">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Lista de Inscripciones</h1>
        <Link href="/inscripciones/create" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
          Crear Turno
        </Link>
      </div>

      <div class="overflow-x-auto">
        <table class="table-auto border-collapse border border-gray-300 w-full">
          <thead>
            <tr class="bg-gray-200">
              <th class="border border-gray-300 px-4 py-2">ID</th>
              <th class="border border-gray-300 px-4 py-2">Nombre</th>
              <th class="border border-gray-300 px-4 py-2">Gestion</th>
              <th class="border border-gray-300 px-4 py-2">Fecha Inscripcion</th>
               <th class="border border-gray-300 px-4 py-2">Estado</th>
                <th class="border border-gray-300 px-4 py-2">Observaciones</th>
              <th class="border border-gray-300 px-4 py-2">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="inscripcion in props.inscripciones" :key="inscripcion.id" class="hover:bg-gray-100">
              <td class="border border-gray-300 px-4 py-2">{{ inscripcion.id }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ inscripcion.estudiante.nombre }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ inscripcion.gestion }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ inscripcion.fecha_inscripcion }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ inscripcion.estado }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ inscripcion.observaciones }}</td>
              <td class="border border-gray-300 px-4 py-2 flex gap-2">
                <Link :href="`/inscripciones/${inscripcion.id}/edit`"
                      class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">
                  Editar
                </Link>
               <!-- Botón Eliminar -->
    <Link
      :href="`/inscripciones/${inscripcion.id}`"
      method="delete"
      as="button"
      class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600"
      @click="() => confirm('¿Deseas eliminar este turno?')"
    >
      Eliminar
    </Link>
              </td>
            </tr>
            <tr v-if="props.inscripciones.length === 0">
              <td colspan="5" class="text-center py-4">No hay turnos registrados</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped>
table th, table td {
  text-align: left;
}
</style>
