<template>
    <div class="w-full grid grid-cols-2 gap-4">
        <div class="space-y-2">
            <label
                class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Ingrese
                Motivo</label>
            <textarea v-model="form.motivo" type="text" placeholder="Motivo o razón"
                class="flex resize-none h-20 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
        </textarea>
            <template v-for="error in errores?.motivo">
                <InputError :message="error" />
            </template>
        </div>
        <div class="space-y-2">
            <label
                class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Ingrese
                Observaciones</label>
            <textarea v-model="form.observaciones" type="text" placeholder="Observaciones de devolucion"
                class="flex resize-none h-20 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
    </textarea>
            <template v-for="error in errores?.observaciones">
                <InputError :message="error" />
            </template>
        </div>
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                for="numeroDoc">Ingrese numero de reserva</label>
            <SelectorReserva v-model="form.reserva_id" />
            <template v-for="error in errores?.reserva_id">
                <InputError :message="error" />
            </template>
        </div>
        <div class="space-y-2">
            <label
                class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Fecha</label>
            <input v-model="form.fecha_devolucion" type="date"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
            <template v-for="error in errores?.fecha_devolucion">
                <InputError :message="error" />
            </template>
        </div>
    </div>
</template>
<script setup lang="ts">
import { defaultDevolucionForm, DevolucionForm } from '../types/Devolucion';
import { defineEmits, ref, watch } from "vue";
import SelectorReserva from './SelectorReserva.vue';
import InputError from './InputError.vue';

defineProps<{
    errores: Object
}>();

const emit = defineEmits(["update:form"]);

const form = ref<DevolucionForm>(defaultDevolucionForm());

watch(form, (newForm) => {
    emit("update:form", newForm);
}, { deep: true });

function resetForm() {
  Object.assign(form.value, defaultDevolucionForm());
}

defineExpose({resetForm})
</script>