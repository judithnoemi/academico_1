<script setup lang="ts">
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';



const props = defineProps({
  estudiantes: {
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
  <Head title="Estudiantes" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex flex-col gap-4">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Lista de Estudiantes</h1>
        <Link href="/estudiantes/create" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
          Crear Estudiantes
        </Link>
      </div>

      <div class="overflow-x-auto">
        <table class="table-auto border-collapse border border-gray-300 w-full">
          <thead>
            <tr class="bg-gray-200">
              <th class="border border-gray-300 px-4 py-2">ID</th>
              <th class="border border-gray-300 px-4 py-2">Nombres</th>
              <th class="border border-gray-300 px-4 py-2">Apellidos</th>
              <th class="border border-gray-300 px-4 py-2">Procedencia</th>
              <th class="border border-gray-300 px-4 py-2">Tipo_Beca</th>
              <th class="border border-gray-300 px-4 py-2">Porcentaje</th>
              <th class="border border-gray-300 px-4 py-2">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="estudiante in props.estudiantes" :key="estudiante.id" class="hover:bg-gray-100">
              <td class="border border-gray-300 px-4 py-2">{{ estudiante.id }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ estudiante.nombres }}</td>
               <td class="border border-gray-300 px-4 py-2">{{ estudiante.apellidos }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ estudiante.procedencia }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ estudiante-tipo_beca }}</td>
               <td class="border border-gray-300 px-4 py-2">{{ estudiante.pocentaje }}</td>
              <td class="border border-gray-300 px-4 py-2 flex gap-2">
                <Link :href="`/estudiantes/${estudiante.id}/edit`"
                      class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">
                  Editar
                </Link>
               <!-- Botón Eliminar -->
    <Link
      :href="`/estudiantes/${estudiante.id}`"
      method="delete"
      as="button"
      class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600"
      @click="() => confirm('¿Deseas eliminar este estudiante?')"
    >
      Eliminar
    </Link>
              </td>
            </tr>
            <tr v-if="props.estudiantes.length === 0">
              <td colspan="5" class="text-center py-4">No hay estudiantes registrados</td>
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
