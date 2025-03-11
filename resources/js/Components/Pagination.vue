<template>
  <div v-if="links.length > 3">
    <div class="flex flex-wrap -mb-1">
      <template v-for="(link, key) in links">
        <div v-if="link.url === null" :key="key"
          class="mb-1 mr-1 px-4 py-3 text-gray-400 text-sm leading-4 border rounded" v-html="link.label" />
        <p @click="consultarData(link.url)" v-else :key="`link-${key}`"
          class="mb-1 mr-1 px-4 py-3 cursor-pointer hover:bg-blue-50 focus:text-indigo-500 text-sm leading-4 border focus:border-indigo-500 rounded"
          :class="{ 'bg-blue-600 text-white': link.active }" v-html="link.label">
        </p>

      </template>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios';

const emit = defineEmits(['cargaData']);

function consultarData(url) {
  axios.get(url)
    .then(response => {
      emit('cargaData', response.data.data, response.data.links);
    });
}

defineProps({
  links: Array,
});

</script>