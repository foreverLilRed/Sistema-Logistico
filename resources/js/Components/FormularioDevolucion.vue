<template>
    <div class="w-full grid grid-cols-2 gap-4">
        <div class="space-y-2">
            <label
                class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Ingrese Motivo</label>
            <textarea v-model="form.motivo" type="text" placeholder="Motivo o razón"
                class="flex resize-none h-20 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
        </textarea>
        </div>
        <div class="space-y-2">
            <label
                class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Ingrese Observaciones</label>
            <textarea v-model="form.observaciones" type="text" placeholder="Observaciones de devolucion"
                class="flex resize-none h-20 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
        </textarea>
        </div>
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                for="numeroDoc">Ingrese numero de reserva</label>
            <input v-model="form.reserva_id" type="number" step="1" placeholder="1"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
        </div>
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Fecha</label>
            <input v-model="form.fecha" type="date"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
        </div>
    </div>
</template>
<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { defaultDevolucionForm, DevolucionForm } from '../types/Devolucion';
import { defineEmits, watch } from "vue";

const emit = defineEmits(["update:form"]);

const form = useForm<DevolucionForm>(defaultDevolucionForm());

watch(form, (newForm) => {
    emit("update:form", newForm);
}, { deep: true });
</script>