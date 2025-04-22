<template>
    <div class="space-y-2">
        <label
            class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Ingrese
            responsable</label>
        <textarea v-model="form.responsable" type="text" placeholder="Responsable, encargado o trabajador"
            class="flex resize-none h-20 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50">
        </textarea>
        <template v-for="error in errores?.responsable">
            <InputError :message="error" />
        </template>
    </div>
</template>
<script setup lang="ts">
import { defaultVentaForm, VentaForm } from '../types/Venta';
import { defineEmits, ref, watch } from "vue";
import InputError from './InputError.vue';

defineProps<{
    errores: Object
}>();

const emit = defineEmits(["update:form"]);

const form = ref<VentaForm>(defaultVentaForm());

watch(form, (newForm) => {
    emit("update:form", newForm);
}, { deep: true });

function resetForm() {
  Object.assign(form.value, defaultVentaForm());
}

defineExpose({resetForm})

</script>