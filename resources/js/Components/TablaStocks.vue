<template>
    <div class="relative overflow-x-auto sm:rounded-lg">
        <div v-if="cargando" class="flex justify-center items-center p-6">
            <svg class="animate-spin h-8 w-8 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
        </div>
        <div v-else-if="!stocks.length" class="p-6 text-center text-gray-500">
            No hay resultados disponibles.
        </div>
        <table v-else class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-[10px] text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Cod. Stock
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Producto
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Unidad
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Costo Unitario
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Costo Total
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Almacen
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Stock Total
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Stock Disponible
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Stock Mínimo
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Gestionar
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="stock in stocks" :key="stock.id" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ stock.id }}
                    </th>
                    <td class="px-6 py-4">
                        {{ stock.item.nombre }}
                    </td>
                    <td class="px-6 py-4">
                        {{stock.unidad.nombre}}
                    </td>
                    <td class="px-6 py-4">
                        {{stock.costo_unitario}}
                    </td>
                    <td class="px-6 py-4">
                        {{stock.costo_total}}
                    </td>
                    <td class="px-6 py-4">
                        {{stock.almacen.nombre}}
                    </td>
                    <td class="px-6 py-4">
                        {{stock.stock_total}}
                    </td>
                    <td class="px-6 py-4">
                        {{stock.stock_disponible}}
                    </td>
                    <td class="px-6 py-4">
                        {{stock.stock_minimo}}
                    </td>
                    <td class="px-6 py-4 flex items-center">
                        <a :href="`/stocks/${stock.id}`" class="font-medium text-xs text-blue-600 dark:text-blue-500 hover:underline">Gestionar</a>
                        <BorrarStock :stock="stock" />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</template>
<script setup lang="ts">
import { defineProps } from 'vue';
import { Stock } from '../types/Stock';
import BorrarStock from './BorrarStock.vue';

defineProps<{
    stocks: Stock[];
    cargando: boolean;
}>();
</script>