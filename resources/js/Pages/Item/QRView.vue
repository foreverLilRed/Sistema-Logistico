<template>
  <div class="pt-16">
    <div class="max-w-xl mx-auto border border-gray-200 rounded-xl p-5 bg-white space-y-5">
      <h2 class="text-lg font-medium text-black tracking-tight border-b border-gray-100 pb-2">
        {{ item.nombre }}
      </h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-3 gap-x-6 text-sm text-gray-800">
        <div>
          <p class="text-gray-500">Categoría</p>
          <p>{{ item.categoria.nombre }}</p>
        </div>
        <div>
          <p class="text-gray-500">Clasificación</p>
          <p>{{ item.clasificacion.nombre }}</p>
        </div>
        <div>
          <p class="text-gray-500">Creación</p>
          <p>{{ item.creacion }}</p>
        </div>
        <div>
          <p class="text-gray-500">Actualización</p>
          <p>{{ item.actualizacion }}</p>
        </div>
      </div>

      <div v-if="item.descripcion" class="pt-4 border-t border-gray-100 text-sm text-gray-800">
        <p class="text-gray-500 mb-1">Descripción</p>
        <p>{{ item.descripcion }}</p>
      </div>

      <div class="pt-4 border-t border-gray-100 text-xs text-gray-500 text-right">
        Grupo Avitare Inmobiliario
      </div>
    </div>
  </div>

</template>

<script setup>
const props = defineProps({
  item: Object
})
</script>
