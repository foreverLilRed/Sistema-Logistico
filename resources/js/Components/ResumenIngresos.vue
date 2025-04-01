<template>
    <div>
        <h1 class="text-2xl font-bold mb-2">Resumen de Ingresos del mes</h1>
        <div class="grid md:grid-cols-2 grid-cols-4 gap-3">
            <Card class="p-2">
                <CardTitle>
                    Fecha de ingreso de mes
                </CardTitle>
                <CardContent class="text-center">
                    {{ data.fecha_maxima }}
                </CardContent>
            </Card>
            <Card class="p-2">
                <CardTitle>
                    Tasa de cumplimiento
                </CardTitle>
                <CardContent class="text-center">
                    {{ data.cantidad_ingresos_total }}
                </CardContent>
            </Card>
            <Card class="p-2">
                <CardTitle>
                    Ingresos del mes
                </CardTitle>
                <CardContent class="text-center">
                    {{ data.cantidad_ingresos_meta }}
                </CardContent>
            </Card>
            <Card class="p-2">
                <CardTitle>
                    Fuera de Fecha
                </CardTitle>
                <CardContent class="text-center">
                    {{ data.cantidad_ingresos_fuera }}
                </CardContent>
            </Card>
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
