<template>
    <AppLayout>
        holas
        <button class="btn btn-success">Success</button>
        <FormularioCategoria />
    </AppLayout>
</template>
<script setup>
import FormularioCategoria from '@/Components/FormularioCategoria.vue';
import AppLayout from '@/Layouts/AppLayout.vue';

const data = defineProps({
    categorias: {
        type: Array,
        required: true
    }
})
</script>