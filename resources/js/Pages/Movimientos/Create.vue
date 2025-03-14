<template>
    <AppLayout>
        <Card class="p-6">
            <CardTitle class="text-2xl">Crear Movimiento</CardTitle>
            <CardDescription>Complete el formulario para crear un nuevo movimiento.</CardDescription>
            <div class="divider"></div>
            <CardContent>
                <div class="grid grid-cols-2 gap-4">
                    <!-- Formulario de Movimiento -->
                    <div>
                        <h2 class="text-xl font-semibold">Formulario de Movimiento</h2>
                        <div class="space-y-2">
                            <label class="text-sm font-medium">Seleccione el tipo de movimiento</label>
                            <select v-model="tipoMovimiento"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                                <option value="">Seleccione...</option>
                                <option value="Compra">Compra</option>
                                <option value="Devolucion">Devolución</option>
                                <option value="Salida">Salida</option>
                                <option value="Reserva">Reserva</option>
                            </select>
                        </div>
                    </div>

                    <!-- Formulario dinámico -->
                    <div v-if="componenteActual">
                        <h2 class="text-xl font-semibold">Formulario de {{ tipoMovimiento }}</h2>
                        <component :is="componenteActual" />
                    </div>
                </div>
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

// Estado para seleccionar el tipo de movimiento
const tipoMovimiento = ref<string>('');

// Computed para determinar qué formulario mostrar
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
</script>
