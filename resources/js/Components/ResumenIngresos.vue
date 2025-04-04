<template>
    <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
        <div class="flex flex-col space-y-1.5 p-4 pb-2">
            <h3 class="tracking-tight text-lg font-bold">Resumen de Ingresos del mes</h3>
        </div>
        <div class="p-4 pt-0">
            <div class="grid gap-4">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium">Fecha de ingreso de mes</div>
                    <div class="text-sm">{{ data.fecha_maxima }}</div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium">Tasa de cumplimiento</div>
                    <div class="flex items-center gap-1"><span class="text-sm font-bold">
                            {{ data.cantidad_ingresos_total }}
                        </span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-arrow-up h-4 w-4 text-emerald-500">
                            <path d="m5 12 7-7 7 7"></path>
                            <path d="M12 19V5"></path>
                        </svg></div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium">Ingresos del mes</div>
                    <div class="text-sm font-bold">
                        {{ data.cantidad_ingresos_meta }}
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium">Fuera de Fecha</div>
                    <div class="text-sm font-bold">
                        {{ data.cantidad_ingresos_fuera }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import axios from 'axios';
import { ref, onMounted } from 'vue';
import Card from './Card.vue';
import CardTitle from './CardTitle.vue';
import CardContent from './CardContent.vue';

const data = ref({})

onMounted(() => {
    axios
        .get('/invokables/resumen-ingresos')
        .then((response) => {
            data.value = response.data;
        })
        .catch((error) => {
            console.error("Error al obtener los datos:", error);
        });
});
</script>
