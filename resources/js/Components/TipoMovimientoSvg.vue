<template>
    <div :class="[
        'flex items-center justify-center w-6 h-6 rounded-full',
        isGreen ? 'bg-green-100' : 'bg-red-100'
    ]">
        <svg v-if="isGreen" width="16px" height="16px" viewBox="0 0 24 24" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path
                d="M14 15.6569V10M14 10H8.34315M14 10L5.63604 18.364M10.2432 20.8278C13.0904 21.3917 16.1575 20.5704 18.364 18.364C21.8787 14.8492 21.8787 9.15076 18.364 5.63604C14.8492 2.12132 9.15076 2.12132 5.63604 5.63604C3.42957 7.84251 2.60828 10.9096 3.17216 13.7568"
                stroke="#199400" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>

        <svg v-else width="16px" height="16px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M10 8.34315V14M10 14H15.5M10 14L18.364 5.63604M13.7568 3.17216C10.9096 2.60828 7.84251 3.42957 5.63604 5.63604C2.12132 9.15076 2.12132 14.8492 5.63604 18.364C9.15076 21.8787 14.8492 21.8787 18.364 18.364C20.5704 16.1575 21.3917 13.0904 20.8278 10.2432"
                stroke="#940000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </div>
</template>

<script setup>
import { computed, defineProps } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true
    }
});

const greenStatuses = ['Compra','Devolucion','Ingreso'];

const isGreen = computed(() => greenStatuses.includes(props.status));
</script>