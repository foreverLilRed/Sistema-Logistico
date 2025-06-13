<template>
    <AppLayout>
        <div class="grid grid-cols-2 gap-4">
            <ResumenIngresos/>
            <ResumenSalidas/>
        </div>
        <Card class="p-4 mt-4">
            <CardTitle class="text-xl">
                Lista de Movimientos
            </CardTitle>
            <CardDescription>
                Cree, busque y gestione movimientos
            </CardDescription>
            <CardContent class="mt-6">
                <div class="flex items-center gap-2 mb-4">
                    <InputSearch placeholder="Buscar por ID de Stock, Unidad o Item" @searchUpdated="updateSearch" />
                </div>
                <TablaMovimientos @actualizarMovimientos="fetchMovimientos" :movimientos="movimientos" :cargando="cargando" />
                <Pagination v-if="links.length" :links="links" @cargaData="asignarPropiedades"
                    class="w-fit mt-4 mx-auto" />
            </CardContent>
        </Card>
    </AppLayout>
</template>
<script setup lang="ts">
import { onMounted, ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Movimiento } from '../../types/Movimiento';
import { Movible } from '../../types/Movible';
import axios from 'axios';
import TablaMovimientos from '../../Components/TablaMovimientos.vue';
import Pagination from '../../Components/Pagination.vue';
import Card from '../../Components/Card.vue';
import CardContent from '../../Components/CardContent.vue';
import CardTitle from '../../Components/CardTitle.vue';
import CardDescription from '../../Components/CardDescription.vue';
import InputSearch from '../../Components/InputSearch.vue';
import ResumenIngresos from '../../Components/ResumenIngresos.vue';
import ResumenSalidas from '../../Components/ResumenSalidas.vue';

const movimientos = ref<Movimiento<Movible>[]>([]);
const search = ref('');
const links = ref<{ url: string | null; label: string; active: boolean }[]>([]);
const cargando = ref<boolean>(false);

function updateSearch(newSearch: string) {
    search.value = newSearch;
    fetchMovimientos();
}

function fetchMovimientos() {
    cargando.value = true;
    axios.get(route('movimientos.search', { search: search.value }))
        .then(response => {
            asignarPropiedades(response.data.data, response.data.links);
        })
        .catch(() => {
            cargando.value = false;
        });
};

function asignarPropiedades(nuevosMovimientos: Movimiento<Movible>[], nuevosLinks: typeof links.value) {
    movimientos.value = nuevosMovimientos;
    links.value = nuevosLinks;
    cargando.value = false;
}

onMounted(() => {
    fetchMovimientos();
});
</script>