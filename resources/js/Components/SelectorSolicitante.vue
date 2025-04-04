<script setup lang="ts">
import { ref, defineProps, defineEmits, watch, onMounted, nextTick } from 'vue';
import axios from 'axios';
import { Solicitante } from '../types/Solicitante';

const props = defineProps({
    modelValue: Number
});
const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const search = ref('');
const solicitantees = ref<Solicitante[]>([]);
const selectedSolicitante = ref<Solicitante | null>(null);
const dropdown = ref<HTMLElement | null>(null);
const openUpwards = ref(false);

defineExpose({fetchSolicitantes})

watch(() => props.modelValue, (newVal) => {
    selectedSolicitante.value = solicitantees.value.find(c => c.id === newVal) || null;
});

async function fetchSolicitantes() {
    try {
        const response = await axios.get('/solicitantes', { params: { busqueda: search.value || '' } });
        solicitantees.value = response.data.original
    } catch (error: any) {
        console.error('Error al obtener solicitantees:', error);
        alert(`Error al obtener solicitantees: ${error.response?.data?.message || error.message || 'Error desconocido'}`);
    }
}

function selectSolicitante(solicitante: Solicitante) {
    selectedSolicitante.value = solicitante;
    isOpen.value = false;
    emit('update:modelValue', solicitante.id);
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

onMounted(fetchSolicitantes);
</script>

<template>
    <div class="relative" ref="dropdown">
        <!-- Botón de selección -->
        <button @click="toggleDropdown"
            class="w-full px-4 py-2 bg-black text-white text-sm font-medium rounded-md shadow-md transition active:scale-95 hover:bg-gray-800 inline-flex items-center justify-between"
            type="button">
            <span class="truncate">{{ selectedSolicitante ? selectedSolicitante.encargado : 'Seleccionar solicitante' }}</span>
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
                <input type="text" v-model="search" @input="fetchSolicitantes"
                    class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-md bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Buscar solicitante..." />
            </div>

            <!-- Lista de solicitantees con nuevo estilo -->
            <ul v-if="solicitantees.length" class="max-h-60 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                <li v-for="solicitante in solicitantees" :key="solicitante.id" @click="selectSolicitante(solicitante)"
                    class="cursor-pointer px-4 py-3 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <span class="truncate">{{ solicitante.encargado }}</span>
                    <svg v-if="selectedSolicitante?.id === solicitante.id" class="w-4 h-4 text-blue-500" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </li>
            </ul>

            <!-- Mensaje si no hay solicitantees -->
            <p v-else class="text-center text-gray-500 py-2">No se encontraron solicitantees</p>
        </div>
    </div>
</template>
