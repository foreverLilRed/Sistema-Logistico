<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const collapsed = ref(false);
const openDropdown = ref(null);
const page = usePage();

const navItems = [
  { label: 'Dashboard', href: '/', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
  { label: 'Categorias', href: '/categorias', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
  { label: 'Inventario General', href: '/inventario', icon: 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' },
  {
    label: 'Productos',
    href: '#',
    icon: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    children: [
      { label: 'Gestionar', href: '/items' },
      { label: 'Crear', href: '/items/create' },
    ],
  },
  { label: 'Stocks', href: '/stocks', icon: 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4' },
  {
    label: 'Movimientos',
    href: '#',
    icon: 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
    children: [
      { label: 'Gestionar', href: '/movimientos/' },
      { label: 'Crear', href: '/movimientos/create' },
    ],
  },
  {
    label: 'Comprobantes',
    href: '/comprobantes',
    icon: 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z'
  },
  {
    label: 'Gestión de usuarios',
    href: '/usuarios',
    icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'
  },
  {
    label: "Reportes",
    href: "/reportes",
    icon: "M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm1 11h-4v3h4v-3zm-7-1H7v-2h1v2zm0 3H7v-2h1v2zm2-3H9v-2h1v2zm0 3H9v-2h1v2zm2-3h-1v-2h1v2zm0 3h-1v-2h1v2zm4-6v8h-4v-3H9v-5h8zm-6-2H7V7h1v2zm2 0H9V7h1v2zm2 0h-1V7h1v2z"
  },
  {
    label: 'Configuración',
    href: '/configuracion',
    icon: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
  }

];

const currentPath = computed(() => page.url);

const isActive = (item) => {
  if (item.href === currentPath.value) return true;
  if (item.children) {
    return item.children.some(child => child.href === currentPath.value);
  }
  return false;
};

const toggleDropdown = (index) => {
  // Solo alternar si no estamos en la ruta activa
  if (!isActive(navItems[index])) {
    openDropdown.value = openDropdown.value === index ? null : index;
  }
};

// Abrir dropdown automáticamente si la ruta actual está en los hijos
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
      <h2 v-if="!collapsed" class="text-lg font-semibold">Logística</h2>
      <button @click="collapsed = !collapsed" class="ml-auto" :class="collapsed ? 'mx-auto' : ''">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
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
              <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                </svg>
                <span v-if="!collapsed">{{ item.label }}</span>
              </div>
              <svg v-if="!collapsed"
                :class="['transition-transform duration-200', openDropdown === index ? 'rotate-180' : 'rotate-0']"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6" class="h-2 w-4 ml-auto">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m1 1 4 4 4-4" />
              </svg>
            </button>

            <transition name="dropdown">
              <ul v-if="(openDropdown === index || isActive(item)) && !collapsed"
                class="ml-4 mt-1 space-y-1 border-l border-gray-300 pl-3">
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
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
              stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
            </svg>
            <span v-if="!collapsed">{{ item.label }}</span>
          </a>
        </li>
      </ul>
    </nav>
    <div class="border-t p-4">
      <div v-if="!collapsed" class="text-xs text-muted-foreground">
        <p>© 2025 Avitare Grupo Inmobiliario</p>
        <p>Versión {{ $page.props.version }}</p>
      </div>
      <div v-else class="flex justify-center">
        <span class="text-xs text-muted-foreground">v1.0</span>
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