<template>
    <div class="space-y-2">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Ingrese descripción</label>
        <textarea v-model="form.descripcion" type="text" placeholder="Motivo o razón"
            class="flex resize-none h-20 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
        </textarea>
    </div>
</template>
<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { defaultSalidaForm, SalidaForm } from '../types/Salida';
import { defineEmits, watch } from "vue";

const emit = defineEmits(["update:form"]);

const form = useForm < SalidaForm > (defaultSalidaForm());

watch(form, (newForm) => {
    emit("update:form", newForm);
}, { deep: true });
</script>