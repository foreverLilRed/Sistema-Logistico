<template>
    <div class="w-full grid grid-cols-2 gap-4">
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                for="selectTipoDoc">Seleccione un tipo de Documento</label>
            <select v-model="form.tipo_documento"
                class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50"
                aria-label="Seleccione un tipo de Documento" id="selectTipoDoc">
                <option value="" disabled selected>Tipo de Documento</option>
                <option value="FACTURA">Factura</option>
                <option value="BOLETA">Boleta</option>
                <option value="RECIBO">Recibo</option>
                <option value="OTRO">Otro</option>
            </select>
            <template v-for="error in errores?.tipo_documento">
                <InputError :message="error" />
            </template>
        </div>
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                for="numeroDoc">Ingrese numero de documento</label>
            <input v-model="form.numero_documento" type="text" placeholder="F1-0023-239"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
            <template v-for="error in errores?.numero_documento">
                <InputError :message="error" />
            </template>
        </div>
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                for="fechaCompra">Fecha</label>
            <input id="fechaCompra" v-model="form.fecha" type="date"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
            <template v-for="error in errores?.fecha">
                <InputError :message="error" />
            </template>
        </div>
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none" for="montoCompra">Monto</label>
            <input id="montoCompra" v-model="formattedMonto" type="text" inputmode="numeric" @blur="handleBlur"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                placeholder="S/. 0.00" />
            <template v-for="error in errores?.monto">
                <InputError :message="error" />
            </template>
        </div>
    </div>
</template>
<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { CompraForm, defaultCompraForm } from '../types/Compra';
import { defineEmits, watch } from "vue";

const props = defineProps<{
    errores: Object
}>();

const emit = defineEmits(["update:form"]);

const form = ref<CompraForm>(defaultCompraForm());

import { ref, computed } from "vue";
import InputError from './InputError.vue';

const rawMonto = ref("");

const formattedMonto = computed({
    get: () => {
        if (!rawMonto.value) return "S/. 0.00";

        let num = parseInt(rawMonto.value, 10) / 100;
        form.value.monto = num;
        return `S/. ${num.toFixed(2)}`;
    },
    set: (value) => {
        rawMonto.value = value.replace(/\D/g, "").slice(0, 9);
    }
});

const handleBlur = () => {
    if (!rawMonto.value) {
        rawMonto.value = "0";
        form.value.monto = 0;
    }
};

watch(form, (newForm) => {
    emit("update:form", newForm);
}, { deep: true });

function resetForm() {
  Object.assign(form.value, defaultCompraForm());
  rawMonto.value = "";
}

defineExpose({resetForm})
</script>