<template>
    <h1 class="font-semibold text-2xl">Registrar Nuevo Item</h1>
        <form @submit.prevent="guardarItem">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div class="flex flex-col space-y-2">
                    <SimpleInput v-model="form.nombre" label="Nombre" id="nombre" name="nombre"
                        placeholder="Nombre del item" />
                    <InputError :message="form.errors.nombre" />
                    <SimpleTextArea v-model="form.descripcion" label="Descripcion" id="descripcion" name="descripcion"
                        placeholder="Descripcion del Item (Opcional)" />
                    <InputError :message="form.errors.descripcion" />
                </div>
                <div>
                    <label
                        class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Categoria
                    </label>
                    <SelectorCategoria @categoria-seleccionada="cambioDeCategoria" class="mt-1" />
                    <InputError :message="form.errors.categoria_id" />
                </div>
            </div>
            <button class="btn btn-success btn-block mt-4">Guardar Item</button>
        </form>
</template>
<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ItemForm, defaultItemForm } from '@/types/Item';
import { CategoriaID } from '../../types/Categoria';
import { onErrorCaptured } from 'vue';
import InputError from './InputError.vue';
import SelectorCategoria from './SelectorCategoria.vue';
import SimpleInput from './SimpleInput.vue';
import SimpleTextArea from './SimpleTextArea.vue';

const form = useForm<ItemForm>(defaultItemForm());

function cambioDeCategoria(categoria: CategoriaID) {
    form.categoria_id = categoria;
}

function guardarItem() {
    form.post(route('items.store'), {
        preserveState: false,
        onSuccess: () => {
            form.reset();
        },
    });
}

onErrorCaptured((error) => {
    console.error('Error capturado:', error);
});

</script>