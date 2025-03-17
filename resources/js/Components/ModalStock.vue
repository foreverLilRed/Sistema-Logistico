<template>
    <button @click="modalStatus = true"
        class="px-3 py-1 bg-black text-white text-sm font-medium rounded shadow-md transition transform active:scale-95 hover:bg-gray-800">
        Crear Stock
    </button>

    <DialogModal :show="modalStatus" @close="closeModal" maxWidth="lg">
        <template #title>
            Creación de Stock
        </template>

        <template #content>
            <FormularioStock @saved="emitirStockCreado"/>
        </template>
    </DialogModal>
</template>
<script setup>
import { ref } from 'vue';
import DialogModal from './DialogModal.vue';
import FormularioStock from './FormularioStock.vue';

const modalStatus = ref(false);
const closeModal = () => {
    modalStatus.value = false;
};

const emit = defineEmits(['stockCreado'])

function emitirStockCreado(){
    closeModal()
    emit("stockCreado")
}
</script>