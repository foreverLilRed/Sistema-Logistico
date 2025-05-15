<template>
    <AppLayout>
        <h1 class="font-semibold text-2xl">Registrar Nuevo Item</h1>
        <form @submit.prevent="guardarItem">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div class="flex flex-col space-y-2">
                    <div>
                        <SimpleInput v-model="form.nombre" label="Nombre" id="nombre" name="nombre"
                        placeholder="Nombre del item" />
                    <InputError :message="form.errors.nombre" />
                    <BusquedaItemsSimilares :consulta="form.nombre" />
                    </div>
                    <SimpleTextArea v-model="form.descripcion" label="Descripcion" id="descripcion" name="descripcion"
                        placeholder="Descripcion del Item (Opcional)" />
                    <InputError :message="form.errors.descripcion" />
                </div>
                <div class="flex flex-col space-y-5">
                    <div>
                        <label class="text-sm font-medium leading-none">Categoría</label>
                        <SelectorCategoria v-model="form.categoria_id" class="mt-1" />
                        <InputError :message="form.errors.categoria_id" />
                    </div>
                    <div>
                        <label class="text-sm font-medium leading-none">Clasificación</label>
                        <SelectorClasificacion v-model="form.clasificacion_id" class="mt-1" />
                        <InputError :message="form.errors.clasificacion_id" />
                    </div>

                </div>
            </div>
            <button class="btn btn-success btn-block mt-4" :disabled="form.processing">Guardar Item</button>
        </form>
    </AppLayout>
</template>

<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { push } from 'notivue';
import AppLayout from '../../Layouts/AppLayout.vue';
import SimpleInput from '../../Components/SimpleInput.vue';
import SimpleTextArea from '../../Components/SimpleTextArea.vue';
import { ItemForm, defaultItemForm } from '@/types/Item';
import SelectorCategoria from '../../Components/SelectorCategoria.vue';
import InputError from '../../Components/InputError.vue';
import SelectorClasificacion from '../../Components/SelectorClasificacion.vue';
import BusquedaItemsSimilares from '../../Components/BusquedaItemsSimilares.vue';

const form = useForm<ItemForm>(defaultItemForm());

function guardarItem() {
    const notification = push.promise("Guardando item...");

    form.post(route('items.store'), {
        preserveState: true,
        onSuccess: () => {
            notification.resolve("Item guardado exitosamente!");
            form.reset();
        },
        onError: (error: any) => {
            const errorMessage = error.response?.data?.error || "";
            notification.reject({
                title: 'Error al guardar el item',
                message: errorMessage || 'Por favor, intenta de nuevo.'
            });
        }
    });
}
</script>
