<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const collapsed = ref(false);
const openDropdown = ref(null);
const page = usePage();

const navItems = [
  { label: 'Dashboard', href: '/' },
  { label: 'Categorias', href: '/categorias' },
  {
    label: 'Items',
    href: '#',
    children: [
      { label: 'Gestionar', href: '/items' },
      { label: 'Crear', href: '/items/create' },
      { label: 'Abastecer', href: '/items/abastecer' },
    ],
  },
  {
    label: 'Movimientos',
    href: '#',
    children: [
      { label: 'Crear', href: '/movimientos/create' },
    ],
  },
  { label: 'Eventos', href: '/eventos' },
  { label: 'Grupo de Trabajo', href: '/grupo' },
  { label: 'Perfil', href: '/perfil' },
  { label: 'Permisos', href: '/permisos' },
  { label: 'Productividad', href: '/productividad' },
  { label: 'Mensajes', href: '/mensajes' },
  { label: 'Configuración', href: '/configuracion' },
];

// Obtiene la URL actual
const currentPath = computed(() => page.url);

// Verifica si el item o algún hijo está activo
const isActive = (item) => {
  if (item.href === currentPath.value) return true;
  if (item.children) {
    return item.children.some(child => child.href === currentPath.value);
  }
  return false;
};

// Expande el dropdown si una subruta está activa
const toggleDropdown = (index) => {
  openDropdown.value = openDropdown.value === index ? null : index;
};

// Abre el dropdown si una subruta está activa al cargar
navItems.forEach((item, index) => {
  if (item.children && isActive(item)) {
    openDropdown.value = index;
  }
});
</script>

<template>
  <div :class="[
    'relative flex flex-col border-r bg-sidebar text-sidebar-foreground transition-all duration-300',
    collapsed ? 'w-16' : 'w-64'
  ]">
    <div class="flex h-16 items-center justify-between border-b px-4">
      <h2 v-if="!collapsed" class="text-lg font-semibold">Kaizen Corp</h2>
      <button @click="collapsed = !collapsed" class="ml-auto" :class="collapsed ? 'mx-auto' : ''">
        <span class="h-5 w-5">☰</span>
      </button>
    </div>

    <nav class="flex-1 overflow-auto p-2">
      <ul class="space-y-1">
        <li v-for="(item, index) in navItems" :key="index">
          <div v-if="item.children" class="relative">
            <button @click="toggleDropdown(index)" :class="[
              'flex items-center justify-between w-full rounded-md px-3 py-2 text-sm font-semibold hover:bg-sidebar-accent hover:text-sidebar-accent-foreground',
              isActive(item) ? 'bg-sidebar-accent text-sidebar-accent-foreground' : ''
            ]">
              <span v-if="!collapsed">{{ item.label }}</span>
              <svg v-if="!collapsed"
                :class="['transition-transform duration-200', openDropdown === index ? 'rotate-180' : 'rotate-0']"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6" class="h-2 w-4 ml-auto">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m1 1 4 4 4-4" />
              </svg>
            </button>

            <transition name="dropdown">
              <ul v-if="openDropdown === index && !collapsed" class="ml-4 mt-1 space-y-1 border-l border-gray-300 pl-3">
                <li v-for="(subItem, subIndex) in item.children" :key="subIndex">
                  <a :href="subItem.href" :class="[
                    'block px-3 py-1 text-sm font-medium text-muted-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground rounded-md',
                    subItem.href === currentPath ? 'bg-sidebar-accent text-sidebar-accent-foreground' : ''
                  ]">
                    {{ subItem.label }}
                  </a>
                </li>
              </ul>
            </transition>
          </div>

          <a v-else :href="item.href" :class="[
            'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-semibold hover:bg-sidebar-accent hover:text-sidebar-accent-foreground',
            isActive(item) ? 'bg-sidebar-accent text-sidebar-accent-foreground' : ''
          ]">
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

<style>
.dropdown-enter-active,
.dropdown-leave-active {
  transition: max-height 0.3s ease-out, opacity 0.2s;
  overflow: hidden;
}

.dropdown-enter-from,
.dropdown-leave-to {
  max-height: 0;
  opacity: 0;
}

.dropdown-enter-to,
.dropdown-leave-from {
  max-height: 100px;
  opacity: 1;
}
</style>
