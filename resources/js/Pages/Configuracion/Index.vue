<template>
    <AppLayout>
        <div class="grid grid-cols-2">
            <div>
                <label for="default-range" class="block text-lg font-semibold text-gray-700 dark:text-gray-300">
                    Días de Ingreso: {{ form.dias_tolerancia }}
                </label>
                <p class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                    Días en los que se considera el ingreso de requerimientos del mes anterior
                </p>
                <div class="flex items-center gap-4 mt-4">
                    <span class="text-gray-700 dark:text-gray-300 text-sm">1</span>
                    <input id="default-range" type="range" v-model="form.dias_tolerancia" :min="1" :max="diasMes"
                        class="w-full h-2 bg-gray-300 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer transition-all accent-blue-500 focus:ring-2 focus:ring-blue-500">
                    <span class="text-gray-700 dark:text-gray-300 text-sm">{{ diasMes }}</span>
                </div>
            </div>
        </div>
        <button class="btn btn-accent mt-6 btn-sm" @click="actualizarConfiguracion">Guardar</button>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { push } from 'notivue';

const props = defineProps({
    diasMes: Number,
    diasIngreso: Number
});

const form = ref({
    dias_tolerancia: props.diasIngreso 
});

function actualizarConfiguracion(){
    const notification = push.promise("Guardando almacén...");
    router.visit('/configuracion', {
        method: 'post',
        data: form.value,
        preserveState: true,
        onSuccess: () => {
            notification.resolve('Configuraciones guardadas correctamente');
        },
        onError: (e) => {
            console.error(e);
            notification.reject({
                title: 'Errores de validación',
            });
        }
    });
}

</script>