<script setup lang="ts">
import { ref } from 'vue';
import DialogModal from './DialogModal.vue';
import { router } from '@inertiajs/vue3';
import { push } from 'notivue';
const modalStatus = ref(false);
const closeModal = () => {
    modalStatus.value = false;
};

const props = defineProps({
    movimiento: Number
})

const emit = defineEmits(['updateMovimiento']);
const isSubmitting = ref(false);
function revertirMovimiento() {
    isSubmitting.value = true;
    router.delete(`/movimientos/${props.movimiento}`, {
        onSuccess: () => {
            push.success('Movimiento revertido correctamente');
            emit('updateMovimiento');
        },
        onError: () => {
            push.error('Error al revertir el movimiento');
        },
        onFinish: () => {
            isSubmitting.value = false;
            closeModal();
        }
    });
}

</script>

<template>
    <button @click="modalStatus = true"
        class="bg-red-500 text-white font-semibold text-xs px-1 py-0.5 rounded transition-all duration-300 ease-in-out transform hover:scale-105 hover:bg-red-700 focus:outline-none focus:shadow-outline">
        Revertir
    </button>

    <DialogModal :show="modalStatus" @close="closeModal" maxWidth="sm">
        <template #title>
            Creación de Área
        </template>

        <template #content>
            <form @submit.prevent="revertirMovimiento">
                <h1 class="text-red-500 font-semibold text-base">¿Desea revetir el movimiento?</h1>
                <p class="italic mt-1">Esta acción es irreversible</p>
                <button type="submit" :disabled="isSubmitting" class="btn btn-success btn-block mt-4">
                    {{ isSubmitting ? "Guardando..." : "Revertir movimiento" }}
                </button>
            </form>
        </template>
    </DialogModal>
</template>