<script setup lang = "ts">
import { ref, defineProps, defineEmits, watch, onMounted } from 'vue';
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

onMounted(fetchUnidades);
</script>

<template>
    <div class="relative" ref="dropdown">
        <button @click="isOpen = !isOpen"
            class="w-full px-4 py-1.5 bg-black text-white text-sm font-medium rounded-md shadow-md transition transform active:scale-95 hover:bg-gray-800 inline-flex items-center justify-center gap-2"
            type="button">
            {{ selectedUnidad ? selectedUnidad.nombre : 'Seleccionar unidad' }}
            <svg class="w-2.5 h-2.5 ml-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 10 6">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 1 4 4 4-4" />
            </svg>
        </button>

        <div v-if="isOpen" class="absolute z-10 bg-white rounded-lg shadow-md w-full mt-2 dark:bg-gray-700">
            <div class="p-3">
                <input type="text" v-model="search" @input="fetchUnidades"
                    class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Buscar unidad..." />
            </div>

            <ul v-if="unidades.length" class="max-h-48 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                <li v-for="unidad in unidades" :key="unidad.id" @click="selectUnidad(unidad)"
                    class="cursor-pointer px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                    {{ unidad.nombre }}
                </li>
            </ul>

            <p v-else class="text-center text-gray-500 py-2">No se encontraron unidades</p>
        </div>
    </div>
</template>
