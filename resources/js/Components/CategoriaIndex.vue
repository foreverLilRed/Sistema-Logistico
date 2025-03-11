<template>
  <div>
    <h1 class="text-xl font-bold mb-4">Lista de Categorías</h1>

    <InputSearch @searchUpdated="updateSearch" class="mb-4"/>
    <CategoriaTable :categorias="categorias" :cargando="cargando" />

    <Pagination v-if="links.length" :links="links" @cargaData="asignarPropiedades" class="w-fit mt-4 mx-auto"/>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watchEffect } from 'vue';
import axios from 'axios';
import Pagination from '@/Components/Pagination.vue';
import { Categoria } from '@/types/Categoria';
import CategoriaTable from './CategoriaTable.vue';
import InputSearch from './InputSearch.vue';
import FormularioCategoria from './FormularioCategoria.vue';
import DialogModal from './DialogModal.vue';

const modalStatus = ref(false);
const closeModal = () => {
    modalStatus.value = false;
};

const categorias = ref<Categoria[]>([]);
const search = ref('');
const links = ref<{ url: string | null; label: string; active: boolean }[]>([]);
const cargando = ref<boolean>(false); // Estado de carga

function asignarPropiedades(nuevasCategorias: Categoria[], nuevosLinks: typeof links.value) {
  categorias.value = nuevasCategorias;
  links.value = nuevosLinks;
  cargando.value = false; 
}

function updateSearch(newSearch: string) {
  search.value = newSearch;
  fetchCategorias();
}

function fetchCategorias() {
  cargando.value = true; 
  axios.get(route('categorias.search', { search: search.value }))
    .then(response => {
      asignarPropiedades(response.data.data, response.data.links);
    })
    .catch(() => {
      cargando.value = false; // Desactivar carga en caso de error
    });
};

watchEffect(() => {
  if (links.value.length) {
    console.log("Links actualizados:", links.value);
  }
});

onMounted(() => {
  fetchCategorias();
});
</script>
