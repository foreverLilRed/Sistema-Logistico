<template>
    <AppLayout>
        <Card class="p-6">
            <CardTitle class="text-2xl">Crear Movimiento</CardTitle>
            <CardDescription>Complete el formulario para crear un nuevo movimiento.</CardDescription>
            <div class="divider"></div>
            <CardContent>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <FormularioMovimiento :formMovimiento="formMovimiento" />
                    </div>

                    <div>
                        <div class="space-y-2">
                            <CardTitle class="text-lg">Tipo de Movimiento</CardTitle>
                            <nav class="tabs space-x-1 rtl:space-x-reverse overflow-x-auto" aria-label="Tabs"
                                role="tablist" aria-orientation="horizontal">
                                <button type="button" v-for="tipo in tiposMovimiento" :key="tipo"
                                    @click="tipoMovimiento = tipo"
                                    class="grow btn btn-text active-tab:bg-primary active-tab:text-white hover:text-primary hover:bg-primary/20"
                                    :class="{ 'bg-primary text-white': tipoMovimiento === tipo }">
                                    {{ tipo }}
                                </button>
                            </nav>
                        </div>
                        <div v-if="componenteActual" class="mt-4">
                            <h2 class="text-xl font-semibold">Formulario de {{ tipoMovimiento }}</h2>
                            <component :is="componenteActual" @update:form="handleMovible"/>
                        </div>
                        <div v-else class="text-gray-500 text-center py-4">
                            Seleccione un tipo de movimiento para continuar.
                        </div>
                    </div>
                </div>
            </CardContent>
        </Card>
        {{ formMovimiento }}
    </AppLayout>
</template>
<script setup lang="ts">
import { ref, computed } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import Card from '../../Components/Card.vue';
import CardContent from '../../Components/CardContent.vue';
import CardDescription from '../../Components/CardDescription.vue';
import CardTitle from '../../Components/CardTitle.vue';
import FormularioCompra from '../../Components/FormularioCompra.vue';
import FormularioDevolucion from '../../Components/FormularioDevolucion.vue';
import FormularioReserva from '../../Components/FormularioReserva.vue';
import FormularioSalida from '../../Components/FormularioSalida.vue';
import FormularioMovimiento from '../../Components/FormularioMovimiento.vue';
import { useForm } from '@inertiajs/vue3';
import { defaultMovimientoForm, MovimientoForm } from '../../types/Movimiento';
import { Movible } from '../../types/Movible';

const tiposMovimiento = ['Compra', 'Devolucion', 'Salida', 'Reserva'];

const formMovimiento = useForm<MovimientoForm<Movible>>(defaultMovimientoForm({}));

const tipoMovimiento = ref<string>('');

const componenteActual = computed(() => {
    switch (tipoMovimiento.value) {
        case 'Compra':
            return FormularioCompra;
        case 'Devolucion':
            return FormularioDevolucion;
        case 'Salida':
            return FormularioSalida;
        case 'Reserva':
            return FormularioReserva;
        default:
            return null;
    }
});

function handleMovible(movible: Movible){
    formMovimiento.movible = movible;
}
</script>
