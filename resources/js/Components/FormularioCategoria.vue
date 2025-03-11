<template>
<div class="w-96">
  <label class="label label-text" for="defaultInput"> Full name </label>
  <input type="text" placeholder="John Doe" class="input" id="defaultInput" />
</div>
</template>
<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    nombre: '',
    descripcion: ''
});
</script>