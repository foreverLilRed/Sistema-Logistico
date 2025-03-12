<template>
    <Card class="p-4">
        <CardTitle class="text-xl">
            Crear Categoria
        </CardTitle>
        <CardDescription>
            Agrega categorias para items
        </CardDescription>
        <CardContent class="mt-2">
            <form @submit.prevent="guardarCategoria">
                <SimpleInput v-model="form.nombre" label="Nombre" id="nombre" name="nombre"
                    placeholder="Nombre de Categoria" />
                <InputError :message="form.errors.nombre" />
                <SimpleInput v-model="form.descripcion" label="Descripcion" id="descripcion" name="descripcion"
                    placeholder="Descripcion de Categoria (Opcional)" />
                <InputError :message="form.errors.descripcion" />
                <button :disabled="form.processing" type="submit" class="btn btn-success btn-block mt-3">Guardar</button>
            </form>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { CategoriaForm, defaultCategoriaForm } from "@/types/Categoria";
import InputError from './InputError.vue';
import Card from './Card.vue';
import CardDescription from './CardDescription.vue';
import CardTitle from './CardTitle.vue';
import CardContent from './CardContent.vue';
import Boton from './SimpleInput.vue';
import SimpleInput from './SimpleInput.vue';

const form = useForm<CategoriaForm>(defaultCategoriaForm());

function guardarCategoria() {
    form.post("/categorias", {
        preserveState: false,
        onSuccess: () => {
            form.reset();
        },
    });
}
</script>