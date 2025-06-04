<template>
    <AppLayout>
        Gestionar usuarios
        <CrearArea/>
        <div class="grid grid-cols-2">
            <div>{{ areas }}</div>
        <div>{{ usuarios }}</div>

        </div>

    </AppLayout>
</template>
<script setup lang="ts">
import { onMounted, ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import CrearArea from '../../Components/CrearArea.vue';

const props = defineProps({
    areas: Object,
    usuarios: Object
})

</script>
