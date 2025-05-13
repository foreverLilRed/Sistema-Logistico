<template>
    <span :class="[
        'px-3 py-0.5 rounded-full text-xs font-semibold',
        badgeColors[type] || 'bg-gray-300 text-gray-700'
    ]">
        {{ type }}
    </span>
</template>

<script setup>
import { defineProps } from 'vue';

const props = defineProps({
    type: {
        type: String,
        required: true
    }
});

const badgeColors = {
    Compra: 'bg-blue-100 text-blue-800',
    Salida: 'bg-yellow-100 text-yellow-800',
    Reserva: 'bg-purple-100 text-purple-800',
    Devolucion: 'bg-orange-100 text-orange-800',
    Venta: 'bg-red-100 text-red-800',
    Ingreso: 'bg-green-100 text-green-800',
};
</script>