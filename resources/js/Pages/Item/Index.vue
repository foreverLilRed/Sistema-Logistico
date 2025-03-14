<template>
    <AppLayout>
      <FormularioAlmacen/>
      <h1 class="text-xl font-bold mb-4">Lista de Items</h1>
        <InputSearch @searchUpdated="updateSearch" class="mb-4"/>
        <TableItem :items="items" :cargando="cargando"/>

        <Pagination v-if="links.length" :links="links" @cargaData="asignarPropiedades" class="w-fit mt-4 mx-auto"/>
    </AppLayout>
</template>
<script setup lang="ts">
import FormularioItem from '../../Components/FormularioItem.vue';
import TableItem from '../../Components/TableItem.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import FormularioAlmacen from '../../Components/FormularioAlmacen.vue';

import { onMounted, ref } from 'vue';
import { Item } from '../types/Item';
import axios from 'axios';
import InputSearch from '../../Components/InputSearch.vue';
import Pagination from '../../Components/Pagination.vue';


const items = ref<Item[]>([]);
const search = ref('');
const links = ref<{ url: string | null; label: string; active: boolean }[]>([]);
const cargando = ref<boolean>(false); 

function asignarPropiedades(nuevosItems: Item[], nuevosLinks: typeof links.value) {
  items.value = nuevosItems;
  links.value = nuevosLinks;
  cargando.value = false; 
}

function updateSearch(newSearch: string) {
  search.value = newSearch;
  fetchCategorias();
}

function fetchCategorias() {
  cargando.value = true; 
  axios.get(route('items.search', { search: search.value }))
    .then(response => {
      asignarPropiedades(response.data.data, response.data.links);
    })
    .catch(() => {
      cargando.value = false; 
    });
};

onMounted(() => {
  fetchCategorias();
});
</script>