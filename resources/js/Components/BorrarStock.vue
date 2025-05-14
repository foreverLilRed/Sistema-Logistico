<template>
    <button @click="modalStatus = true"
        class="px-3 py-1 text-xs text-red-500 transition transform hover:scale-105 active:scale-100">
        <svg width="16px" height="16px" class="hover:scale-110 transition-transform duration-200" viewBox="0 0 24 24"
            fill="none" xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path d="M10 12V17" stroke="#ff0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                </path>
                <path d="M14 12V17" stroke="#ff0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                </path>
                <path d="M4 7H20" stroke="#ff0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                </path>
                <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10" stroke="#ff0000"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" stroke="#ff0000"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </g>
        </svg>
    </button>
    <DialogModal :show="modalStatus" @close="closeModal" maxWidth="sm">
        <template #title>
            Borrar stock
        </template>

        <template #content>

            <p class="text-gray-600">Estás a punto de eliminar el siguiente stock y sus movimientos asociados. <br> Esta acción es irreversible.</p>

            <div class="grid grid-cols-2 gap-4 text-sm mt-3 text-gray-700">
                <div>
                    <p class="font-semibold text-gray-900">Item:</p>
                    <p>{{ stock.item.nombre }}</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-900">Categoría:</p>
                    <p>{{ stock.item.categoria.nombre }}</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-900">Clasificación:</p>
                    <p>{{ stock.item.clasificacion.nombre }}</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-900">Almacén:</p>
                    <p>{{ stock.almacen.nombre }}</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-900">Unidad:</p>
                    <p>{{ stock.unidad.nombre }}</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-900">Stock disponible:</p>
                    <p>{{ stock.stock_disponible }}</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-900">Stock mínimo:</p>
                    <p>{{ stock.stock_minimo }}</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-900">Mayor demandante:</p>
                    <p>{{ stock.mayor_demandante?.area }} - {{ stock.mayor_demandante?.encargado }}</p>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <button @click="closeModal"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                    Cancelar
                </button>

                <button @click="eliminarStock"
                    class="px-4 py-2 rounded-lg disabled:bg-red-400 bg-red-600 text-white hover:bg-red-700">
                    Eliminar definitivamente
                </button>
            </div>
        </template>
    </DialogModal>
</template>
<script setup lang="ts">
import { ref } from 'vue';
import { Stock } from '../types/Stock';
import DialogModal from './DialogModal.vue';
import { push } from 'notivue';
import { router, usePage } from '@inertiajs/vue3';
import { watch } from 'fs';

const props = defineProps<{
    stock: Stock
}>();

const modalStatus = ref(false);
const closeModal = () => {
    modalStatus.value = false;
};

const page = usePage<any>();

function eliminarStock() {
    const notification = push.promise("Solicitando eliminacion...");
    router.visit(`/stocks/${props.stock.id}`, {
        method: 'delete',
        onSuccess: () => {
            if (page.props.flash?.error) {
                notification.reject(page.props.flash.error);
            } else {
                notification.resolve(page.props.flash?.success ?? "Eliminado correctamente");
            }
            closeModal();
        },
        onError: () => {
            notification.reject("Error inesperado");
        }
    });
}
</script>