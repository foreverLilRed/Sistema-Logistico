<template>
    <div>
        <h2 class="text-xl font-semibold">Formulario de Movimiento</h2>
        <div class="w-full grid grid-cols-2 gap-4">
            <!-- Stock -->
            <div class="space-y-2">
                <label class="text-sm font-medium">Stock</label>
                <SelectorStock v-model="localForm.stock_id"/>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium">Descripción</label>
                <input v-model="localForm.descripcion" type="text"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Monto</label>
                <input v-model="localForm.monto" type="number" step="0.01"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Fecha</label>
                <input v-model="localForm.fecha" type="date"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
            </div>
            <div class="space-y-2 col-span-2">
                <label class="text-sm font-medium">Observaciones</label>
                <textarea v-model="localForm.observaciones" rows="3"
                    class="w-full border resize-none border-input bg-background px-3 py-2 text-sm rounded-md"></textarea>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { defineProps, defineEmits, computed } from 'vue';
import { MovimientoForm } from '../types/Movimiento';
import SelectorStock from './SelectorStock.vue';

// Recibe `form` del padre
const props = defineProps<{ form: MovimientoForm }>();

// Emite cambios al padre
const emit = defineEmits(['update:form']);

// Computed para modificar el form y emitir cambios
const localForm = computed({
    get: () => props.form,
    set: (value) => emit('update:form', value)
});
</script>
