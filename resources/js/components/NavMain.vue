<script setup lang="ts">
import {
  SidebarGroup,
  SidebarGroupLabel,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from '@/components/ui/sidebar';
import { urlIsActive } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutDashboard,
   Users, 
   ShieldHalf,
   GraduationCap, 
   FileText, 
   BarChart,
   Book,
   UserCheck,
   Clipboard,
   icons
  } from 'lucide-vue-next';

const page = usePage();

//  Menú de Administración
const adminItems = [
  { title: 'Menu', href: '/dashboard', icon: LayoutDashboard },
  { title: 'Usuarios', href: '/usuarios', icon: Users },
 
];

// Menú de Turnos
const turnosItems = [
  {title: 'Turnos', href:'/turnos', icon: ShieldHalf},
];

// Menú de Carreras
const carrerasItems = [
  {title: 'Carreras', href:'/carreras', icon: Book },
];
// Menú de Estudiantes
const estudiantesItems = [
  {title: 'Estudiantes', href:'/estudiantes', icon: UserCheck },
];
// Menú de Inscripciones
const inscripcionesItems = [
  {title: 'Inscripciones', href:'/inscripciones', icon: Clipboard},
];
//  Menú de Reportes
const reportItems = [
  { title: 'Reportes', href: '/reportes', icon: BarChart },
];
</script>

<template>
  <!-- Grupo Administración -->
  <SidebarGroup class="px-2 py-0">
    <SidebarGroupLabel>Administración</SidebarGroupLabel>
    <SidebarMenu>
      <SidebarMenuItem v-for="item in adminItems" :key="item.title">
        <SidebarMenuButton
          as-child
          :is-active="urlIsActive(item.href, page.url)"
          :tooltip="item.title"
        >
          <Link :href="item.href">
            <component :is="item.icon" class="w-4 h-4" />
            <span>{{ item.title }}</span>
          </Link>
        </SidebarMenuButton>
      </SidebarMenuItem>
    </SidebarMenu>
  </SidebarGroup>

  <!-- Grupo Turnos -->
  <SidebarGroup class="px-2 py-0">
    <SidebarGroupLabel>Turnos</SidebarGroupLabel>
    <SidebarMenu>
      <SidebarMenuItem v-for="item in turnosItems" :key="item.title">
        <SidebarMenuButton
          as-child
          :is-active="urlIsActive(item.href, page.url)"
          :tooltip="item.title"
        >
          <Link :href="item.href">
            <component :is="item.icon" class="w-4 h-4" />
            <span>{{ item.title }}</span>
          </Link>
        </SidebarMenuButton>
      </SidebarMenuItem>
    </SidebarMenu>
  </SidebarGroup>

  <!-- Grupo Carreras -->
  <SidebarGroup class="px-2 py-0">
    <SidebarGroupLabel>Carreras</SidebarGroupLabel>
    <SidebarMenu>
      <SidebarMenuItem v-for="item in carrerasItems" :key="item.title">
        <SidebarMenuButton
          as-child
          :is-active="urlIsActive(item.href, page.url)"
          :tooltip="item.title"
        >
          <Link :href="item.href">
            <component :is="item.icon" class="w-4 h-4" />
            <span>{{ item.title }}</span>
          </Link>
        </SidebarMenuButton>
      </SidebarMenuItem>
    </SidebarMenu>
  </SidebarGroup>

  <!-- Grupo Estudiantes -->
  <SidebarGroup class="px-2 py-0">
    <SidebarGroupLabel>Estudiantes</SidebarGroupLabel>
    <SidebarMenu>
      <SidebarMenuItem v-for="item in estudiantesItems" :key="item.title">
        <SidebarMenuButton
          as-child
          :is-active="urlIsActive(item.href, page.url)"
          :tooltip="item.title"
        >
          <Link :href="item.href">
            <component :is="item.icon" class="w-4 h-4" />
            <span>{{ item.title }}</span>
          </Link>
        </SidebarMenuButton>
      </SidebarMenuItem>
    </SidebarMenu>
  </SidebarGroup>

  <!-- Grupo Inscripciones -->
  <SidebarGroup class="px-2 py-0">
    <SidebarGroupLabel>Inscripciones</SidebarGroupLabel>
    <SidebarMenu>
      <SidebarMenuItem v-for="item in inscripcionesItems" :key="item.title">
        <SidebarMenuButton
          as-child
          :is-active="urlIsActive(item.href, page.url)"
          :tooltip="item.title"
        >
          <Link :href="item.href">
            <component :is="item.icon" class="w-4 h-4" />
            <span>{{ item.title }}</span>
          </Link>
        </SidebarMenuButton>
      </SidebarMenuItem>
    </SidebarMenu>
  </SidebarGroup>

  <!-- Grupo Reportes -->
  <SidebarGroup class="px-2 py-0">
    <SidebarGroupLabel>Reportes</SidebarGroupLabel>
    <SidebarMenu>
      <SidebarMenuItem v-for="item in reportItems" :key="item.title">
        <SidebarMenuButton
          as-child
          :is-active="urlIsActive(item.href, page.url)"
          :tooltip="item.title"
        >
          <Link :href="item.href">
            <component :is="item.icon" class="w-4 h-4" />
            <span>{{ item.title }}</span>
          </Link>
        </SidebarMenuButton>
      </SidebarMenuItem>
    </SidebarMenu>
  </SidebarGroup>
</template>