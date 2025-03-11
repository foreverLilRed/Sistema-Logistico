<script setup>
import { useAttrs } from 'vue';

const attrs = useAttrs();
</script>

<template>
  <div class="text-sm text-muted-foreground" v-bind="attrs">
    <slot />
  </div>
</template>
