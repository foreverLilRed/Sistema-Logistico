<script setup lang="ts">
import { ref, defineProps, defineEmits, watch, onMounted, nextTick } from 'vue';
import { Stock } from '../types/Stock';
import axios from 'axios';

const props = defineProps({
    modelValue: Number
});
const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const search = ref('');
const stocks = ref<Stock[]>([]);
const selectedStock = ref<Stock | null>(null);
const dropdown = ref<HTMLElement | null>(null);
const openUpwards = ref(false);

defineExpose({ fetchStocks })

watch(() => props.modelValue, (newVal) => {
    selectedStock.value = stocks.value.find(c => c.id === newVal) || null;
});

async function fetchStocks() {
    try {
        const response = await axios.get('/stocks/search', { params: { search: search.value || '' } });
        stocks.value = response.data.data;
    } catch (error: any) {
        console.error('Error al obtener stocks:', error);
        alert(`Error al obtener stocks: ${error.response?.data?.message || error.message || 'Error desconocido'}`);
    }
}

function selectStock(stock: Stock) {
    selectedStock.value = stock;
    isOpen.value = false;
    emit('update:modelValue', stock.id);
}

function toggleDropdown() {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        nextTick(() => {
            if (dropdown.value) {
                const rect = dropdown.value.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                openUpwards.value = rect.bottom + 250 > windowHeight;
            }
        });
    }
}

onMounted(fetchStocks);
</script>

<template>
    <div class="relative" ref="dropdown">
        <button @click="toggleDropdown"
            class="w-full px-4 py-2 bg-black text-white text-sm font-medium rounded-md shadow-md transition active:scale-95 hover:bg-gray-800 inline-flex items-center justify-between"
            type="button">
            <span class="truncate">{{ selectedStock ? selectedStock.item.nombre + ' - ' + selectedStock.almacen.nombre : 'Seleccionar stock' }}</span>
            <svg class="w-3 h-3 ml-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 10 6">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 1 4 4 4-4" />
            </svg>
        </button>
        <div v-if="isOpen"
            class="absolute z-10 bg-white rounded-lg shadow-md w-full dark:bg-gray-700 transition-transform duration-200 ease-out"
            :class="openUpwards ? 'bottom-full mb-2 transform-origin-bottom' : 'top-full mt-2 transform-origin-top'">
            <div class="p-3 border-b dark:border-gray-600">
                <input type="text" v-model="search" @input="fetchStocks"
                    class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-md bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Buscar stock..." />
            </div>
            <ul v-if="stocks.length" class="max-h-60 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                <li v-for="stock in stocks" :key="stock.id" @click="selectStock(stock)"
                    class="border-t-[1px] border-gray-400 pt-3 cursor-pointer px-4 py-3 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <div class="flex flex-col w-full">
                        <div class="flex justify-between">
                            <span class="text-gray-900 font-semibold dark:text-gray-100">
                                ID: {{ stock.id }} - {{ stock.item.nombre }}
                            </span>
                            <span class="text-gray-600 text-xs dark:text-gray-400">({{ stock.unidad.nombre }})</span>
                        </div>

                        <div class="px-2 py-0.5 text-xs border-[1px] border-black rounded-full my-1 w-fit ml-0">
                            {{ stock.almacen.nombre }}</div>
                        <div class="text-xs flex justify-between mt-1">
                            <span class="text-blue-600 dark:text-blue-400">Total: {{ stock.stock_total }}</span>
                            <span
                                :class="stock.stock_disponible > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-500 dark:text-red-400'">
                                Disponible: {{ stock.stock_disponible }}
                            </span>
                        </div>
                    </div>
                    <svg v-if="selectedStock?.id === stock.id" class="w-4 h-4 text-blue-500 ml-2"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </li>
            </ul>
            <p v-else class="text-center text-gray-500 py-2">No se encontraron stocks</p>
        </div>
    </div>
</template>
