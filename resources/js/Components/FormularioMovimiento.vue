<template>
    <div>
        <h2 class="text-xl font-semibold">Formulario de Movimiento</h2>
        <div class="w-full grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-sm font-medium">Stock</label>
                <SelectorStock ref="selectorRef" v-model="localForm.stock_id" />
                <template v-for="error in errores.stock_id">
                    <InputError :message="error" />
                </template>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium">Solicitante</label>
                <SelectorSolicitante ref="selectorRefSolicitante" v-model="localForm.solicitante_id"/>
                <template v-for="error in errores.solicitante_id">
                    <InputError :message="error" />
                </template>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Cantidad</label>
                <input v-model="localForm.monto" type="number" step="0.01"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
                <template v-for="error in errores.monto">
                    <InputError :message="error" />
                </template>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Fecha</label>
                <input v-model="localForm.fecha" type="date"
                    class="w-full border border-input bg-background px-3 py-2 text-sm rounded-md">
                <template v-for="error in errores.fecha">
                    <InputError :message="error" />
                </template>
            </div>
            <div class="space-y-2 col-span-2">
                <label class="text-sm font-medium">Observaciones</label>
                <textarea v-model="localForm.observaciones" rows="3"
                    class="w-full border resize-none border-input bg-background px-3 py-2 text-sm rounded-md"></textarea>
                <template v-for="error in errores.observaciones">
                    <InputError :message="error" />
                </template>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { defineProps, defineEmits, computed, ref } from 'vue';
import { MovimientoForm } from '../types/Movimiento';
import SelectorStock from './SelectorStock.vue';
import InputError from './InputError.vue';
import SelectorSolicitante from './SelectorSolicitante.vue';

const props = defineProps<{
    form: MovimientoForm,
    errores: Object
}>();

const emit = defineEmits(['update:form']);

const localForm = computed({
    get: () => props.form,
    set: (value) => emit('update:form', value)
});

const selectorRef = ref(null);
const selectorRefSolicitante = ref(null);

function actualizarFormulario(){
    selectorRef.value.fetchStocks()
    selectorRefSolicitante.value.fetchSolicitantes()
}

defineExpose({actualizarFormulario})
</script>
