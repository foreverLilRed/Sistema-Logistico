<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Components/Welcome.vue';
import SegmentacionCategorias from '../Components/SegmentacionCategorias.vue';
import SegmentacionItemsIngresados from '../Components/SegmentacionItemsIngresados.vue';
import SegmentacionConsumoArea from '../Components/SegmentacionConsumoArea.vue';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { watch } from 'vue';
import Card from '../Components/Card.vue';
import CardTitle from '../Components/CardTitle.vue';
import CardContent from '../Components/CardContent.vue';
import CardDescription from '../Components/CardDescription.vue';
import ListaResumidaAgotados from '../Components/ListaResumidaAgotados.vue';
import ListaResumidaPeligro from '../Components/ListaResumidaPeligro.vue';
import CharLinearSalidas from '../Components/CharLinearSalidas.vue';
import { push } from 'notivue';

const props = defineProps({
    segmentacion_consumos_area: Object,
    agotados: Object,
    peligro: Object,
    consumos_totales: Object
})

const filtros_segmentacion_consumos_area = ref({
    segmentacion_area_inicio: '',
    segmentacion_area_fin: ''
})

const filtros_consumos_totales = ref({
    consumos_totales_inicio: '',
    consumos_totales_fin: '',
    consumos_totales_periodo: 'semana'
})

function buscarConsumosTotales() {
    const filtros = filtros_consumos_totales.value;

    if (filtros.consumos_totales_inicio && filtros.consumos_totales_fin && filtros.consumos_totales_periodo) {
        router.visit('/dashboard', {
            method: 'get',
            preserveState: true,
            only: ['consumos_totales'],
            data: filtros,
            onSuccess: () => {
                push.success('Consumos totales actualizados');
            },
            onError: () => {
                push.error('Error al actualizar los consumos totales');
            }
        });
    }
}

function buscarSegmentacionConsumosArea(){
    router.visit('/dashboard',{
        method: 'get',
        preserveState: true,
        only: ['segmentacion_consumos_area'],
        data: filtros_segmentacion_consumos_area.value
    })
}

watch(filtros_segmentacion_consumos_area, () => {
    buscarSegmentacionConsumosArea()
}, { deep: true }
)
</script>

<template>
    <AppLayout title="Dashboard">
        <Card class="mb-4">
            <CardTitle class="mt-4 ms-4 text-xl">
                Consumos por área
            </CardTitle>
            <CardDescription>
                <p class="flex items-center ms-4">
                    <span>Movimientos de tipo salida desde </span>
                    <input 
                    class="border-none outline-none text-xs bg-transparent appearance-none"
                    v-model="filtros_segmentacion_consumos_area.segmentacion_area_inicio" type="date">
                    <span>hasta</span>
                    <input 
                    class="border-none outline-none text-xs bg-transparent appearance-none"
                    v-model="filtros_segmentacion_consumos_area.segmentacion_area_fin" type="date">

                </p>
            </CardDescription>
            <CardContent>
                <SegmentacionConsumoArea
                    :data="segmentacion_consumos_area"
                />
            </CardContent>
        </Card>
        <Card class="mb-4">
            <CardTitle class="mt-4 ms-4 text-xl">
                Consumos totales por fechas
            </CardTitle>
            <CardDescription>
                <p class="flex items-center ms-4 mt-2">
                    <span>Movimientos de tipo salida desde </span>
                    <input 
                    class="border-none outline-none text-xs bg-transparent appearance-none"
                    v-model="filtros_consumos_totales.consumos_totales_inicio" type="date">
                    <span>hasta</span>
                    <input 
                    class="border-none outline-none text-xs bg-transparent appearance-none"
                    v-model="filtros_consumos_totales.consumos_totales_fin" type="date">
                    <span>periodo</span>
                    <select 
                    class="border-none outline-none text-xs bg-transparent appearance-none"
                    v-model="filtros_consumos_totales.consumos_totales_periodo">
                        <option value="dia">Día</option>
                        <option value="semana" selected>Semana</option>
                        <option value="mes">Mes</option>
                    </select>
                    <button 
                    class="border-none bg-green-500 outline-none text-xs text-white font-semibold px-1.5 py-1 rounded-md hover:bg-green-600 cursor-pointer"
                    @click="buscarConsumosTotales">
                        Buscar
                    </button>
                </p>
            </CardDescription>
            <CardContent>
                <CharLinearSalidas :datos="consumos_totales"/>
            </CardContent>
        </Card>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <SegmentacionCategorias />
            <SegmentacionItemsIngresados/>
            <ListaResumidaAgotados
            :agotados="props.agotados"/>
            <ListaResumidaPeligro
            :peligro="props.peligro"/>
        </div>
    </AppLayout>
</template>