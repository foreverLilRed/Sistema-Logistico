<script setup>
import { useAttrs } from 'vue';

const attrs = useAttrs();
</script>

<template>
  <h2 class="font-semibold leading-none tracking-tight" v-bind="attrs">
    <slot />
  </h2>
</template>
