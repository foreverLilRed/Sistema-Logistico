<template>


    <div class="relative overflow-x-auto sm:rounded-lg">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Identificador
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Item
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Unidad
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Almacen
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Stock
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
                        {{stock.almacen.nombre}}
                    </td>
                    <td class="px-6 py-4">
                        Movimientos
                    </td>
                    <td class="px-6 py-4">
                        <a href="#" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Gestionar</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</template>
<script setup lang="ts">
import { defineProps } from 'vue';
import { Stock } from '../types/Stock';

defineProps<{
    stocks: Stock[];
    cargando: boolean;
}>();
</script>