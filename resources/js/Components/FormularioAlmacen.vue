<template>
    <button @click="modalStatus = true"
        class="px-3 py-1 bg-black text-white text-sm font-medium rounded shadow-md transition transform active:scale-95 hover:bg-gray-800">
        Agregar Almacén
    </button>

    <DialogModal :show="modalStatus" @close="closeModal" maxWidth="sm">
        <template #title>
            Creación de Almacén
        </template>

        <template #content>
            <form @submit.prevent="saveAlmacen">
                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none">Ingrese nombre del almacén</label>
                    <input v-model="formAlmacen.nombre" type="text"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                        :class="{ 'border-red-500': errors.nombre }">
                    <span v-if="errors.nombre" class="text-red-500 text-xs" v-for="(error, index) in errors.nombre"
                        :key="index">
                        {{ error }}
                    </span>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none">Dirección del almacén</label>
                    <input v-model="formAlmacen.direccion" type="text"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                        :class="{ 'border-red-500': errors.direccion }">
                    <span v-if="errors.direccion" class="text-red-500 text-xs"
                        v-for="(error, index) in errors.direccion" :key="index">
                        {{ error }}
                    </span>
                </div>
                <button :disabled="loading" class="btn btn-success btn-block mt-4">
                    {{ loading ? "Guardando..." : "Guardar Almacén" }}
                </button>
            </form>
        </template>
    </DialogModal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import axios from 'axios';
import { push } from 'notivue';
import DialogModal from './DialogModal.vue';
import { AlmacenForm, defaultAlmacenForm } from '../types/Almacen';

const modalStatus = ref(false);
const closeModal = () => {
    modalStatus.value = false;
};

const emit = defineEmits(['close', 'saved']);

const formAlmacen = ref<AlmacenForm>(defaultAlmacenForm());
const errors = ref<{ [key: string]: string }>({});
const loading = ref(false);

const saveAlmacen = async () => {
    loading.value = true;
    errors.value = {};
    const notification = push.promise("Guardando almacén...");

    try {
        const response = await axios.post(route('almacenes.store'), formAlmacen.value);
        notification.resolve(response.data.success);

        closeModal();
        formAlmacen.value = { nombre: '', direccion: '' };
        emit('saved');
    } catch (error: any) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors;
            notification.reject({
                title: 'Errores de validación',
            });
        } else {
            notification.reject({
                title: 'Error al guardar',
                message: error.response?.data?.error || 'Ocurrió un problema inesperado.',
            });
        }
    } finally {
        loading.value = false;
    }
};

</script>
