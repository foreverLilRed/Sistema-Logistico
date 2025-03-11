<script setup>
import { ref } from 'vue';

const collapsed = ref(false);

const navItems = [
  { label: 'Dashboard', href: '#' },
  { label: 'Categorias', href: '/categorias' },
  { label: 'Boletas', href: '#' },
  { label: 'Eventos', href: '#' },
  { label: 'Grupo de Trabajo', href: '#' },
  { label: 'Perfil', href: '#' },
  { label: 'Permisos', href: '#' },
  { label: 'Productividad', href: '#' },
  { label: 'Mensajes', href: '#' },
  { label: 'Configuración', href: '#' },
];
</script>

<template>
  <div
    :class="['relative flex flex-col border-r bg-sidebar text-sidebar-foreground transition-all duration-300', collapsed ? 'w-16' : 'w-64']"
  >
    <div class="flex h-16 items-center justify-between border-b px-4">
      <h2 v-if="!collapsed" class="text-lg font-semibold">Kaizen Corp</h2>
      <button @click="collapsed = !collapsed" class="ml-auto" :class="collapsed ? 'mx-auto' : ''">
        <span class="h-5 w-5">☰</span>
      </button>
    </div>
    <nav class="flex-1 overflow-auto p-2">
      <ul class="space-y-1">
        <li v-for="(item, index) in navItems" :key="index">
          <a
            :href="item.href"
            :class="['flex items-center gap-3 rounded-md px-3 py-2 text-sm font-semibold hover:bg-sidebar-accent hover:text-sidebar-accent-foreground',
              index === 0 ? 'bg-sidebar-accent text-sidebar-accent-foreground' : '']"
          >
            <span v-if="!collapsed">{{ item.label }}</span>
          </a>
        </li>
      </ul>
    </nav>
    <div class="border-t p-4">
      <div v-if="!collapsed" class="text-xs text-muted-foreground">
        <p>© 2025 Kaizen Corp</p>
        <p>Versión Alfa</p>
      </div>
    </div>
  </div>
</template>
