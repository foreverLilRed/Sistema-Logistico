<template>
    <button @click="modalStatus = true"
        class="px-3 py-1 bg-black text-white text-sm font-medium rounded shadow-md transition transform active:scale-95 hover:bg-gray-800">
        Agregar Área
    </button>

    <DialogModal :show="modalStatus" @close="closeModal" maxWidth="sm">
        <template #title>
            Creación de Área
        </template>

        <template #content>
            <form @submit.prevent="guardarArea">
                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none">Ingrese nombre del área</label>
                    <input v-model="formArea.nombre" type="text"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                    <span v-if="formArea.errors.nombre" class="text-red-500 text-xs" v-for="(error, index) in errors.nombre"
                        :key="index">
                        {{ error }}
                    </span>
                </div>
                <button type="submit" :disabled="formArea.processing" class="btn btn-success btn-block mt-4">
                    {{ formArea.processing ? "Guardando..." : "Guardar Almacén" }}
                </button>
            </form>
        </template>
    </DialogModal>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import DialogModal from './DialogModal.vue';
import { useForm } from '@inertiajs/vue3';
import { push } from 'notivue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();

const modalStatus = ref(false);
const closeModal = () => {
    modalStatus.value = false;
};

const emit = defineEmits(['close', 'saved']);

const formArea = useForm({
    nombre: ''
});

function guardarArea () {
    const notification = push.promise("Guardando área...");
    formArea.post('/areas',{
        onSuccess: () => {
            notification.resolve({
                message: page.props.flash.success || 'Área guardada correctamente',
                type: 'success'
            });
            closeModal();
        },
        onError: () => {
            notification.reject({
                title: 'Errores de validación',
            });
        },
        onFinish: () => {
            formArea.reset();
            closeModal();
        }
    })
};

</script>
