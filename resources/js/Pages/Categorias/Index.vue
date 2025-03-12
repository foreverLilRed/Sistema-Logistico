<template>
    <AppLayout>
        <div class="flex flex-col gap-3">
            <Card class="p-4">
                <CategoriaIndex />
            </Card>
            <FormularioCategoria />
        </div>
    </AppLayout>
</template>

<script setup>
import CategoriaIndex from '@/Components/CategoriaIndex.vue';
import FormularioCategoria from '@/Components/FormularioCategoria.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import CategoriaTable from '../../Components/CategoriaTable.vue';
import DialogModal from '../../Components/DialogModal.vue';
import Card from '../../Components/Card.vue';

</script>