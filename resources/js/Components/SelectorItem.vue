<script setup lang = "ts">
import { ref, defineProps, defineEmits, watch, onMounted } from 'vue';
import axios from 'axios';
import { Item } from '../types/Item';

const props = defineProps({
    modelValue: Number 
});
const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const search = ref('');
const items = ref<Item[]>([]);

const selectedItem = ref<Item | null>(null);

watch(() => props.modelValue, (newVal) => {
    selectedItem.value = items.value.find(c => c.id === newVal) || null;
});

async function fetchItems() {
    try {
        const response = await axios.get('/items/search', { params: { search: search.value || '' } });
        items.value = response.data.data;
    } catch (error: any) {
        console.error('Error al obtener items:', error);
        alert(`Error al obtener items: ${error.response?.data?.message || error.message || 'Error desconocido'}`);
    }
}

function selectItem(item: Item) {
    selectedItem.value = item;
    isOpen.value = false;
    emit('update:modelValue', item.id);
}

onMounted(fetchItems);
</script>

<template>
    <div class="relative" ref="dropdown">
        <button @click="isOpen = !isOpen" type="button"
            class="w-full px-4 py-2 bg-black text-white text-sm font-medium rounded-md shadow-md transition transform active:scale-95 hover:bg-gray-800 inline-flex items-center justify-between">
            <span>{{ selectedItem ? selectedItem.nombre : 'Seleccionar item' }}</span>
            <svg class="w-3 h-3 ml-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
            </svg>
        </button>
        <div v-if="isOpen" class="absolute z-10 bg-white rounded-lg shadow-md w-full mt-2 dark:bg-gray-700">
            <div class="p-3">
                <input type="text" v-model="search" @input="fetchItems"
                    class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-md bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Buscar item..." />
            </div>
            <ul v-if="items.length" class="max-h-60 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                <li v-for="item in items" :key="item.id" @click="selectItem(item)"
                    class="cursor-pointer px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <div class="flex flex-col">
                        <span class="text-gray-900 font-semibold dark:text-gray-100">
                            {{ item.nombre }}
                        </span>
                        <span class="text-gray-600 text-xs dark:text-gray-400">
                            {{ item.categoria.nombre }}
                        </span>
                    </div>
                </li>
            </ul>
            <p v-else class="text-center text-gray-500 py-2">No se encontraron items</p>
        </div>
    </div>
</template>
