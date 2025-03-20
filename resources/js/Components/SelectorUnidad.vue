<script setup lang="ts">
import { ref, defineProps, defineEmits, watch, onMounted, nextTick } from 'vue';
import { Unidad } from '../types/Unidad';
import axios from 'axios';

const props = defineProps({
    modelValue: Number
});
const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const search = ref('');
const unidades = ref<Unidad[]>([]);
const selectedUnidad = ref<Unidad | null>(null);
const dropdown = ref<HTMLElement | null>(null);
const openUpwards = ref(false);

watch(() => props.modelValue, (newVal) => {
    selectedUnidad.value = unidades.value.find(c => c.id === newVal) || null;
});

async function fetchUnidades() {
    try {
        const response = await axios.get('/unidades/search', { params: { search: search.value || '' } });
        unidades.value = response.data.data;
    } catch (error: any) {
        console.error('Error al obtener unidades:', error);
        alert(`Error al obtener unidades: ${error.response?.data?.message || error.message || 'Error desconocido'}`);
    }
}

function selectUnidad(unidad: Unidad) {
    selectedUnidad.value = unidad;
    isOpen.value = false;
    emit('update:modelValue', unidad.id);
}

function toggleDropdown() {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        nextTick(() => {
            if (dropdown.value) {
                const rect = dropdown.value.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                openUpwards.value = rect.bottom + 250 > windowHeight; // Si el dropdown se sale de la pantalla, se abre arriba
            }
        });
    }
}

onMounted(fetchUnidades);
</script>

<template>
    <div class="relative" ref="dropdown">
        <!-- Botón de selección -->
        <button @click="toggleDropdown"
            class="w-full px-4 py-2 bg-black text-white text-sm font-medium rounded-md shadow-md transition active:scale-95 hover:bg-gray-800 inline-flex items-center justify-between"
            type="button">
            <span class="truncate">{{ selectedUnidad ? selectedUnidad.nombre : 'Seleccionar unidad' }}</span>
            <svg class="w-3 h-3 ml-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 10 6">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 1 4 4 4-4" />
            </svg>
        </button>

        <!-- Dropdown con nuevo diseño -->
        <div v-if="isOpen"
            class="absolute z-10 bg-white rounded-lg shadow-md w-full dark:bg-gray-700 transition-transform duration-200 ease-out"
            :class="openUpwards ? 'bottom-full mb-2 transform-origin-bottom' : 'top-full mt-2 transform-origin-top'">

            <!-- Campo de búsqueda -->
            <div class="p-3 border-b dark:border-gray-600">
                <input type="text" v-model="search" @input="fetchUnidades"
                    class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-md bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Buscar unidad..." />
            </div>

            <!-- Lista de unidades con nuevo estilo -->
            <ul v-if="unidades.length" class="max-h-60 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                <li v-for="unidad in unidades" :key="unidad.id" @click="selectUnidad(unidad)"
                    class="cursor-pointer px-4 py-3 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <span class="truncate">{{ unidad.nombre }}</span>
                    <svg v-if="selectedUnidad?.id === unidad.id" class="w-4 h-4 text-blue-500" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </li>
            </ul>

            <!-- Mensaje si no hay unidades -->
            <p v-else class="text-center text-gray-500 py-2">No se encontraron unidades</p>
        </div>
    </div>
</template>
