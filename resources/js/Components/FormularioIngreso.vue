<template>
    <div class="w-full grid grid-cols-2 gap-4">
        <div class="space-y-2">
            <label
                class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Ingrese Observación (Opcional)</label>
            <input v-model="form.observacion" type="text" placeholder="Observación opcional" 
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
            <template v-for="error in errores?.observacion">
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

const form = ref<IngresoForm>(defaultIngresoForm());

import { ref, computed } from "vue";
import InputError from './InputError.vue';
import { defaultIngresoForm, IngresoForm } from '../types/Ingreso';

watch(form, (newForm) => {
    emit("update:form", newForm);
}, { deep: true });

function resetForm() {
    Object.assign(form.value, defaultIngresoForm());
}

defineExpose({resetForm})
</script>