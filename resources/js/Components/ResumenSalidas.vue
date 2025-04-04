<template>
    <div class="rounded-xl border bg-card text-card-foreground shadow-sm" data-v0-t="card">
        <div class="flex flex-col space-y-1.5 p-4 pb-2">
            <h3 class="tracking-tight text-lg font-bold">Resumen de Salidas del mes</h3>
        </div>
        <div class="p-4 pt-0">
            <div class="grid gap-4">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium">Salidas del mes</div>
                    <div class="text-sm">{{ data.cantidad_salidas_mes }}</div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium">Item mas demandado</div>
                    <div class="flex items-center gap-1"><span class="text-sm font-bold">
                            {{ data.item_mas_demandado }}
                        </span></div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium">Rotación</div>
                    <div class="text-sm font-bold">
                        {{ data.rotacion }}%
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import axios from 'axios';
import { ref, onMounted } from 'vue';
const data = ref({})

onMounted(() => {
    axios
        .get('/invokables/resumen-salidas')
        .then((response) => {
            data.value = response.data;
        })
        .catch((error) => {
            console.error("Error al obtener los datos:", error);
        });
});
</script>
