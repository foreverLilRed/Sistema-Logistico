<template>
    <div v-if="links.length > 3">
      <div class="flex flex-wrap -mb-1">
        <template v-for="(link, index) in links" :key="index">
          <span
            v-if="!link.url"
            class="mb-1 mr-1 px-4 py-3 text-gray-400 text-sm leading-4 border rounded"
            v-html="link.label"
          />
          <button
            v-else
            @click="emitirPagina(link.url)"
            class="mb-1 mr-1 px-4 py-3 text-sm leading-4 border rounded hover:bg-blue-50"
            :class="{ 'bg-blue-600 text-white': link.active }"
            v-html="link.label"
          />
        </template>
      </div>
    </div>
  </template>
  
  <script setup>
  const emit = defineEmits(['cambiarPagina']);
  defineProps({ links: Array });
  
  function emitirPagina(url) {
    const pageMatch = url.match(/[\?&]page=(\d+)/);
    if (pageMatch) {
      emit('cambiarPagina', parseInt(pageMatch[1]));
    }
  }
  </script>
  