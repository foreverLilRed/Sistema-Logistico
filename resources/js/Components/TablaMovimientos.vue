<template>
    <div class="relative overflow-x-auto sm:rounded-lg">
        <div v-if="cargando" class="flex justify-center items-center p-6 gap-2">
            <p class="text-sm">Cargando</p>
            <span class="loading loading-bars loading-xs"></span>
        </div>
        <div v-else-if="!movimientos.length" class="p-6 text-center text-gray-500">
            No hay resultados disponibles.
        </div>
        <table v-else class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Unidad
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Producto
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Cantidad
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Fecha
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Tipo
                    </th>
                    <th v-if="conStock" scope="col" class="px-6 py-3">
                        Stock
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Solicitante
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="movimiento in movimientos" :key="movimiento.id"
                    class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                    <td class="px-6 py-4 gap-3">
                        {{ movimiento.stock.unidad?.nombre }}
                    </td>
                    <td class="px-6 py-4 gap-3">
                        {{ movimiento.stock.item?.nombre }}
                    </td>
                    <td class="px-6 py-4">
                        {{ movimiento.monto }}
                    </td>
                    <td class="px-6 py-4">
                        {{ movimiento.fecha }}
                    </td>
                    <td class="px-6 py-4 flex items-center gap-3">
                        <TipoMovimientoBadge :type="movimiento.movible.tipo" />
                        <TipoMovimientoSvg :status="movimiento.movible.tipo" />
                    </td>
                    <td v-if="conStock" class="px-6 py-4">
                        <PopoverStock :stock="movimiento.stock" :key="movimiento.stock.id" />
                    </td>
                    <td class="px-6 py-4">
                        {{ movimiento.solicitante.encargado }}
                    </td>
                    <td class="px-6 py-4">
                        <RevertirMovimiento @update-movimiento="$emit('actualizarMovimientos')" :movimiento="movimiento.id" />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</template>
<script setup lang="ts">
import { defineProps } from 'vue';
import { Stock } from '../types/Stock';
import { Movimiento } from '../types/Movimiento';
import TipoMovimientoSvg from './TipoMovimientoSvg.vue';
import TipoMovimientoBadge from './TipoMovimientoBadge.vue';
import PopoverStock from './PopoverStock.vue';
import RevertirMovimiento from './RevertirMovimiento.vue';

const props = withDefaults(defineProps<{
    conStock?: boolean;
    movimientos: Movimiento<any>[];
    cargando: boolean;
}>(), {
    conStock: true
});
</script>