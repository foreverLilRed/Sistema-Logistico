<script setup lang="ts">
import { ref, defineProps, defineEmits, watch, onMounted, nextTick } from 'vue';
import axios from 'axios';
import { Reserva } from '../types/Reserva';

const props = defineProps({
    modelValue: Number
});
const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const search = ref('');
const reservas = ref<Reserva[]>([]);
const selectedReserva = ref<Reserva | null>(null);
const isDropdownUp = ref(false);
const dropdown = ref<HTMLElement | null>(null);

watch(() => props.modelValue, (newVal) => {
    selectedReserva.value = reservas.value.find(c => c.id === newVal) || null;
});

async function fetchReservas() {
    try {
        const response = await axios.get('/reservas/search', { params: { search: search.value || '' } });
        reservas.value = response.data.data;
    } catch (error: any) {
        console.error('Error al obtener reservas:', error);
        alert(`Error al obtener reservas: ${error.response?.data?.message || error.message || 'Error desconocido'}`);
    }
}

function selectReserva(reserva: Reserva) {
    selectedReserva.value = reserva;
    isOpen.value = false;
    emit('update:modelValue', reserva.id);
}

function toggleDropdown() {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        nextTick(() => {
            if (dropdown.value) {
                const rect = dropdown.value.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                isDropdownUp.value = rect.bottom + 200 > windowHeight;
            }
        });
    }
}

onMounted(fetchReservas);
</script>

<template>
    <div class="relative" ref="dropdown">
        <button @click="toggleDropdown"
            class="w-full px-4 py-1.5 bg-black text-white text-sm font-medium rounded-md shadow-md transition transform active:scale-95 hover:bg-gray-800 inline-flex items-center justify-center gap-2"
            type="button">
            {{ selectedReserva ? selectedReserva.nombre : 'Seleccionar reserva' }}
            <svg class="w-2.5 h-2.5 ml-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 10 6">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 1 4 4 4-4" />
            </svg>
        </button>

        <div v-if="isOpen"
            :class="isDropdownUp ? 'bottom-full mb-2' : 'top-full mt-2'"
            class="absolute z-10 bg-white rounded-lg shadow-md w-full dark:bg-gray-700">
            
            <div class="p-3">
                <input type="text" v-model="search" @input="fetchReservas"
                    class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Buscar reserva..." />
            </div>

            <ul v-if="reservas.length" class="max-h-48 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                <li v-for="reserva in reservas" :key="reserva.id" @click="selectReserva(reserva)"
                    class="cursor-pointer px-4 py-3 border-b hover:bg-gray-100 dark:hover:bg-gray-600 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <span class="font-semibold text-primary">#{{ reserva.id }}</span>
                        <span>{{ reserva.nombre }}</span>
                    </div>

                    <span class="text-gray-500 text-xs">{{ reserva.fecha }}</span>
                </li>
            </ul>

            <p v-else class="text-center text-gray-500 py-2">No se encontraron reservas</p>
        </div>
    </div>
</template>
