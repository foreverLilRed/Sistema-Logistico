<template>
    <div>
        <h2 class="text-xl font-semibold">Formulario de Movimiento</h2>
        <div class="w-full grid grid-cols-2 gap-4">
            <!-- Stock -->
            <div class="space-y-2">
                <label class="text-sm font-medium">Stock</label>
                <input v-model="formMovimiento.stock_id" type="number"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium">Descripción</label>
                <input v-model="formMovimiento.descripcion" type="text"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Monto</label>
                <input v-model="formMovimiento.monto" type="number" step="0.01"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Fecha</label>
                <input v-model="formMovimiento.fecha" type="date"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
            </div>
            <div class="space-y-2 col-span-2">
                <label class="text-sm font-medium">Observaciones</label>
                <textarea v-model="formMovimiento.observaciones" rows="3"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md"></textarea>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { defineProps } from 'vue';
import { MovimientoForm } from '../types/Movimiento';

defineProps<{ formMovimiento: MovimientoForm<any> }>();
</script>
