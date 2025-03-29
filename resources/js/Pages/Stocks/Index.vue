<template>
    <AppLayout>
        <div class="grid grid-cols-4 gap-3 mb-3">
            <Card class="p-3">
                <CardTitle class="text-lg">
                    Inventario Total
                </CardTitle>
                <CardContent class="mt-1.5 text-center">
                    {{total}}
                </CardContent>
            </Card>
            <Card class="p-3">
                <CardTitle class="text-lg">
                    Inventario Disponible
                </CardTitle>
                <CardContent class="mt-1.5 text-center">
                    {{disponible}}
                </CardContent>
            </Card>
            <Card class="p-3">
                <CardTitle class="text-lg">
                    Valor de Inventario
                </CardTitle>
                <CardContent class="mt-1.5 text-center">
                    S/. {{ valor }}
                </CardContent>
            </Card>
            <Card class="p-3">
                <CardTitle class="text-lg">
                    Categoria Predominante
                </CardTitle>
                <CardContent class="mt-1.5 text-center">
                    {{ predominante }}
                </CardContent>
            </Card>
        </div>
        <Card class="p-4">
            <CardTitle class="text-xl">
                Lista de Stocks
            </CardTitle>
            <CardDescription>
                Cree, busque y gestione stocks
            </CardDescription>
            <CardContent class="mt-6">
                <div class="flex items-center gap-2 mb-4">
                    <InputSearch placeholder="Buscar por Item, Almacén o Unidad" @searchUpdated="updateSearch" />
                    <ModalStock @stockCreado="fetchStocks" />
                    <FormularioAlmacen />
                </div>
                <TablaStocks :stocks="stocks" :cargando="cargando" />
                <Pagination v-if="links.length" :links="links" @cargaData="asignarPropiedades"
                    class="w-fit mt-4 mx-auto" />
            </CardContent>
        </Card>
    </AppLayout>
</template>
<script setup lang="ts">
import { onMounted, ref } from 'vue';
import InputSearch from '../../Components/InputSearch.vue';
import ModalStock from '../../Components/ModalStock.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Stock } from '../../types/Stock';
import axios from 'axios';
import TablaStocks from '../../Components/TablaStocks.vue';
import Pagination from '../../Components/Pagination.vue';
import Card from '../../Components/Card.vue';
import CardContent from '../../Components/CardContent.vue';
import CardTitle from '../../Components/CardTitle.vue';
import CardDescription from '../../Components/CardDescription.vue';
import FormularioAlmacen from '../../Components/FormularioAlmacen.vue';

defineProps<{ total: number, disponible: number, valor: number, predominante: string }>();

const stocks = ref<Stock[]>([]);
const search = ref('');
const links = ref<{ url: string | null; label: string; active: boolean }[]>([]);
const cargando = ref<boolean>(false);

function updateSearch(newSearch: string) {
    search.value = newSearch;
    fetchStocks();
}

function fetchStocks() {
    cargando.value = true;
    axios.get(route('stocks.search', { search: search.value }))
        .then(response => {
            asignarPropiedades(response.data.data, response.data.links);
        })
        .catch(() => {
            cargando.value = false;
        });
};

function asignarPropiedades(nuevosStocks: Stock[], nuevosLinks: typeof links.value) {
    stocks.value = nuevosStocks;
    links.value = nuevosLinks;
    cargando.value = false;
}

onMounted(() => {
    fetchStocks();
});
</script>