<template>
    <AppLayout>
        <CategoriaIndex/>
        <FormularioCategoria />
    </AppLayout>
</template>
<script setup>
import CategoriaIndex from '@/Components/CategoriaIndex.vue';
import FormularioCategoria from '@/Components/FormularioCategoria.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import CategoriaTable from '../../Components/CategoriaTable.vue';
</script>