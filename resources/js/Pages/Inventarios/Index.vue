<template>
    <AppLayout>
        Inventarios aca
        {{data}}
    </AppLayout>
</template>
<script setup lang="ts">
import AppLayout from '../../Layouts/AppLayout.vue';

defineProps({
    data: Object
})

</script>