<script setup>
import { useAttrs } from 'vue';

const attrs = useAttrs();
</script>

<template>
  <div class="rounded-xl border bg-card text-card-foreground shadow" v-bind="attrs">
    <slot />
  </div>
</template>
