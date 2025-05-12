<template>
    <button @click="modalStatus = true"
        class="text-xs bg-blue-600 text-white py-0.5 hover:bg-blue-800 font-semibold px-2 rounded-full">Editar</button>
    <DialogModal :show="modalStatus" @close="closeModal" maxWidth="sm">
        <template #title>
            Editar Stock
        </template>
        <template #content>
            <form @submit.prevent="actualizarStock">
                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none">Ingrese stock mínimo</label>
                    <input v-model="form.stock_minimo" type="text"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                    <InputError :message="form.errors.stock_minimo" />
                </div>
                <button :disabled="form.processing" class="btn btn-success btn-block mt-4">
                    {{ form.processing ? "Actualizando..." : "Actualizar Stock" }}
                </button>
            </form>
        </template>
    </DialogModal>
</template>
<script setup lang="ts">
import { ref } from 'vue';
import DialogModal from './DialogModal.vue';
import { defaultStockForm, Stock, StockFormPartial } from '../types/Stock';
import { useForm } from '@inertiajs/vue3';
import InputError from './InputError.vue';
import { push } from 'notivue';


const modalStatus = ref(false);
const closeModal = () => {
    modalStatus.value = false;
};

const props = defineProps<{
    stock: Stock
}>();

const form = useForm<StockFormPartial>({
    stock_minimo: props.stock.stock_minimo,
});

function actualizarStock() {
    const notificacion = push.promise('Actualizando Stock')
    form.put(`/stocks/${props.stock.id}`, {
        onSuccess: () => {
            form.stock_minimo = props.stock.stock_minimo = Number(form.stock_minimo);
            closeModal();
            notificacion.resolve({
                title: 'Stock actualizado',
            });
        },
        onError: (errors) => {
            if (errors.error) {
                notificacion.reject({
                    title: 'Error al buscar',
                    message: errors.error,
                });
            }
        },
    });
}
</script>