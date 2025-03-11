<template>
  <div>
    <h1 class="text-xl font-bold mb-4">Lista de Categorías</h1>
    <CategoriaTable />
    <input v-model="search" @input="fetchCategorias" type="text" placeholder="Buscar por nombre o descripción..."
      class="border px-4 py-2 rounded-md w-full mb-4" />
    <Pagination v-if="links.length" :links="links" @cargaData="asignarPropiedades" />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watchEffect } from 'vue';
import axios from 'axios';
import Pagination from '@/Components/Pagination.vue';
import { Categoria } from '@/types/Categoria';
import CategoriaTable from './CategoriaTable.vue';

const categorias = ref<Categoria[]>([]);
const search = ref('');
const links = ref<{ url: string | null; label: string; active: boolean }[]>([]);

function asignarPropiedades(nuevasCategorias: Categoria[], nuevosLinks: typeof links.value) {
  categorias.value = nuevasCategorias;
  links.value = nuevosLinks;
}

function fetchCategorias() {
  axios.get(route('categorias.search', { search: search.value }))
    .then(response => {
      asignarPropiedades(response.data.data, response.data.links);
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