<template>
    <div class="space-y-2">
        <div class="flex items-center space-x-6">
            <label v-for="clasificacion in clasificaciones" :key="clasificacion.id"
                class="flex items-center space-x-2 cursor-pointer">
                <input type="radio" :value="clasificacion.id" v-model="selectedId" class="accent-black w-4 h-4" />
                <span class="text-sm text-black">{{ clasificacion.nombre }}</span>
            </label>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, defineProps, defineEmits, watch, onMounted } from 'vue';
import axios from 'axios';
import { Clasificacion } from '../types/Clasificacion';

const props = defineProps({
    modelValue: Number
});
const emit = defineEmits(['update:modelValue']);

const clasificaciones = ref<Clasificacion[]>([]);
const selectedId = ref<number | null>(props.modelValue ?? null);

watch(selectedId, (newVal) => {
    emit('update:modelValue', newVal);
});

watch(() => props.modelValue, (newVal) => {
    selectedId.value = newVal ?? null;
});

async function fetchClasificaciones() {
    try {
        const response = await axios.get('/clasificaciones/search', {
            params: { search: '' }
        });
        clasificaciones.value = response.data.data;
    } catch (error: any) {
        console.error('Error al obtener clasificaciones:', error);
        alert(`Error al obtener clasificaciones: ${error.response?.data?.message || error.message || 'Error desconocido'}`);
    }
}

onMounted(fetchClasificaciones);
</script>