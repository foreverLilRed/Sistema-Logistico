<template>
    <div class="w-full grid grid-cols-2 gap-4">
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Ingrese nombre</label>
            <input v-model="form.nombre" type="text"
                placeholder="Solicitante" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
                <template v-for="error in errores?.nombre">
                    <InputError :message="error" />
                </template>
            </div>
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Fecha</label>
            <input v-model="form.fecha" type="date"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
                <template v-for="error in errores?.fecha">
                    <InputError :message="error" />
                </template>
            </div>
    </div>
</template>
<script setup lang="ts">
import { defaultReservaForm, ReservaForm } from '../types/Reserva';
import { defineEmits, ref, watch } from "vue";
import InputError from './InputError.vue';

defineProps<{
    errores: Object
}>();

const emit = defineEmits(["update:form"]);

const form = ref<Omit<ReservaForm<any>, 'movimiento'>>(defaultReservaForm());

watch(form, (newForm) => {
    emit("update:form", newForm);
}, { deep: true });

function resetForm() {
  Object.assign(form.value, defaultReservaForm());
}

defineExpose({resetForm})

</script>