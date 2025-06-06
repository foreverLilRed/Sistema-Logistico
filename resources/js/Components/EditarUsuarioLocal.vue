<template>
    <button @click="modalStatus = true"
        class="px-3 py-1 bg-black text-white text-sm font-medium rounded shadow-md transition transform active:scale-95 hover:bg-gray-800">
        Editar
    </button>

    <DialogModal :show="modalStatus" @close="closeModal" maxWidth="sm">
        <template #title>
            Edición de Usuario
        </template>

        <template #content>
            <form @submit.prevent="editarUsuario">
                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none">Área del usuarios</label>
                    <select v-model="solicitanteForm.area" type="text"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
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
import { push } from 'notivue';
import { router } from '@inertiajs/vue3';

const modalStatus = ref<boolean>(false)

function closeModal(): void {
    modalStatus.value = false
}

const props = defineProps<{
    solicitante: Solicitante,
    areas: Area[]
}>()

const solicitanteForm = useForm({
    id: props.solicitante.id,
    area: props.solicitante.area,
    encargado: props.solicitante.encargado
})

function editarUsuario() {
    const notification = push.promise("Actualizando solicitante...");
    solicitanteForm.put(`/usuarios/${solicitanteForm.id}`,{
        onSuccess: () => {
            closeModal()
            notification.resolve('Solicitante actualizado correctamente')
        },
        onError: (e) => {
            console.error(e);
            notification.reject({
                title: 'Errorer al actualizar al solicitante',
            });
        }
    });
}
</script>