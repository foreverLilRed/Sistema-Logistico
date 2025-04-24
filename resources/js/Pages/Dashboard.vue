<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Components/Welcome.vue';
import SegmentacionCategorias from '../Components/SegmentacionCategorias.vue';
import SegmentacionItemsIngresados from '../Components/SegmentacionItemsIngresados.vue';

</script>

<template>
    <AppLayout title="Dashboard">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <SegmentacionCategorias />
            <SegmentacionItemsIngresados/>
        </div>
    </AppLayout>
</template>
