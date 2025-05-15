<template>
    <div class="relative overflow-x-auto sm:rounded-lg">
        <div v-if="cargando" class="flex justify-center items-center p-6">
            <svg class="animate-spin h-8 w-8 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
        </div>

        <div v-else-if="!items.length" class="p-6 text-center text-gray-500">
            No hay resultados disponibles.
        </div>

        <table v-else class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Nombre</th>
                    <th scope="col" class="px-6 py-3">Descripción</th>
                    <th scope="col" class="px-6 py-3">Creación</th>
                    <th scope="col" class="px-6 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="item in items" :key="item.id"
                    class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ item.nombre }}
                    </th>
                    <td class="px-6 py-4">
                        {{ item.descripcion ?? 'Sin descripción' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ item.creacion }}
                    </td>
                    <td class="px-6 py-4 flex items-center gap-x-4">
                        <a :href="`/items/${item.id}`" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Información</a>
                        <BorrarItem :item="item" />
                        <ItemQRModal v-if="item.clasificacion?.nombre === 'Equipamiento laboral'" :nombre="item.nombre" :itemId="item.id" />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup lang="ts">
import { defineProps } from 'vue';
import { Item } from '../types/Item';
import ItemQRModal from './ItemQRModal.vue';
import BorrarItem from './BorrarItem.vue';

defineProps<{
    items: Item[];
    cargando: boolean;
}>();
</script>
