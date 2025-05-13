<template>
    <AppLayout>
        <Card class="p-5">
            <CardTitle class="text-2xl">Crear Movimiento</CardTitle>
            <CardDescription>Complete el formulario para crear un nuevo movimiento.</CardDescription>
            <div class="divider"></div>
            <CardContent>
                <form @submit.prevent="saveMovimiento">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <FormularioMovimiento ref="FormMovimientoRef" v-model:form="formMovible" :errores="errors" />
                    </div>

                    <div>
                        <div class="space-y-2">
                            <CardTitle class="text-lg">Tipo de Movimiento</CardTitle>
                            <nav class="tabs space-x-1 rtl:space-x-reverse overflow-x-auto text-xs" aria-label="Tabs"
                                role="tablist" aria-orientation="horizontal">
                                <button type="button" v-for="tipo in tiposMovimiento" :key="tipo"
                                    @click="setTipoMovimiento(tipo)"
                                    class="grow btn btn-text active-tab:bg-primary active-tab:text-white hover:text-primary hover:bg-primary/20 text-xs"
                                    :class="{ 'bg-primary text-white': tipoMovimiento === tipo }">
                                    {{ tipo }}
                                </button>
                            </nav>
                        </div>
                        <div v-if="componenteActual" class="mt-4">
                            <h2 class="text-xl font-semibold">Formulario de {{ tipoMovimiento }}</h2>
                            <component :is="componenteActual" @update:form="handleMovimiento" :errores="errors.movible" ref="hijoRef"/>
                        </div>
                        <div v-else class="text-gray-500 text-center py-4">
                            Seleccione un tipo de movimiento para continuar.
                        </div>
                    </div>
                </div>
                <button class="btn btn-success btn-block mt-3" :disabled="loading">Guardar movimiento</button>
                </form>
            </CardContent>
        </Card>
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
import { defaultMovimientoForm, MovimientoForm } from '../../types/Movimiento';
import { push } from 'notivue';
import axios from 'axios';
import { defaultCompraForm } from '../../types/Compra';
import { defaultSalidaForm } from '../../types/Salida';
import { defaultDevolucionForm } from '../../types/Devolucion';
import { defaultReservaForm } from '../../types/Reserva';
import SelectorSolicitante from '../../Components/SelectorSolicitante.vue';
import FormularioVenta from '../../Components/FormularioVenta.vue';
import { defaultVentaForm } from '../../types/Venta';
import FormularioIngreso from '../../Components/FormularioIngreso.vue';
import { defaultIngresoForm } from '../../types/Ingreso';

const tiposMovimiento = ['Compra', 'Devolucion', 'Salida', 'Reserva','Venta','Ingreso'];

const formMovible = ref<MovimientoForm>(defaultMovimientoForm());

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
        case 'Venta':
            return FormularioVenta;
        case 'Ingreso':
            return FormularioIngreso;
        default:
            return null;
    }
});

function setTipoMovimiento(tipo: string) {
    tipoMovimiento.value = tipo;
    
    formMovible.value.movible = getDefaultMovibleForm(tipo);
}

function getDefaultMovibleForm(tipo: string) {
    const forms: Record<string, any> = {
        "Compra": defaultCompraForm(),
        "Salida": defaultSalidaForm(),
        "Devolucion": defaultDevolucionForm(),
        "Reserva": defaultReservaForm(),
        "Venta": defaultVentaForm(),
        "Ingreso": defaultIngresoForm(),
    };

    return forms[tipo] || {};
}

function handleMovimiento(movimiento: any){
    formMovible.value.movible = movimiento
}

const errors = ref<{ [key: string]: string }>({});
const loading = ref(false);

const saveMovimiento= async () => {
    loading.value = true;
    errors.value = {};
    const notification = push.promise("Guardando almacén...");

    try {
        const response = await axios.post(route('movimientos.store'), formMovible.value);
        notification.resolve(response.data.success);
        formMovible.value = defaultMovimientoForm();
        actualizarFormularios()
    } catch (error: any) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors;
            notification.reject({
                title: 'Errores de validación',
            });
        } else {
            notification.reject({
                title: 'Error al guardar',
                message: error.response?.data?.error || 'Ocurrió un problema inesperado.',
            });
        }
    } finally {
        loading.value = false;
    }
};

const hijoRef = ref(null);
const FormMovimientoRef = ref(null)

const actualizarFormularios = () => {
  if (hijoRef.value && FormMovimientoRef.value) {
    hijoRef.value.resetForm();
    FormMovimientoRef.value.actualizarFormulario();
  }
};

</script>
