<template>
    <button @click="modalStatus = true"
        class="px-3 w-full py-2 bg-black text-white text-sm font-medium rounded shadow-md transition transform active:scale-95 hover:bg-gray-800">
        Crear Solicitante
    </button>

    <DialogModal :show="modalStatus" @close="closeModal" maxWidth="sm">
        <template #title>
            Edición de Usuario
        </template>

        <template #content>
            <form @submit.prevent="">
                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none">Área del usuarios</label>
                    <select v-model="solicitanteForm.area" type="text"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                        <option value="" disabled>Seleccione una área</option>
                        <option v-for="area in areas" :value="area.nombre">{{ area.nombre }}</option>    
                    </select>
                </div>
                <div class="space-y-2 mt-2">
                    <label class="text-sm font-medium leading-none">Nombre del usuario</label>
                    <input v-model="solicitanteForm.encargado" type="text"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                </div>
                <button type="submit" :disabled="solicitanteForm.processing" class="btn btn-success btn-block mt-4">
                    {{ solicitanteForm.processing ? "Guardando..." : "Guardar Usuario" }}
                </button>
            </form>
        </template>
    </DialogModal>
</template>
<script setup lang="ts">
import DialogModal from './DialogModal.vue';
import {Solicitante} from '../types/Solicitante';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Area } from '../types/Area';

const modalStatus = ref<boolean>(false)

function closeModal(): void {
    modalStatus.value = false
}

const props = defineProps<{
    areas: Area[]
}>()

const solicitanteForm = useForm({
    area: '',
    encargado: ''
})
</script>