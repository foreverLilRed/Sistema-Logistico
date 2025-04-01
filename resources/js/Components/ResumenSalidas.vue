<template>
    <div>
        <h1 class="text-2xl font-bold mb-2">Resumen de Salidas del mes</h1>
        <div class="grid md:grid-cols-2 grid-cols-4 gap-3">
            <Card class="p-2">
                <CardTitle>
                    Salidas del mes
                </CardTitle>
                <CardContent class="text-center">
                    {{ data.cantidad_salidas_mes }}
                </CardContent>
            </Card>
            <Card class="p-2">
                <CardTitle>
                    Item mas demandado
                </CardTitle>
                <CardContent class="text-center">
                    {{ data.item_mas_demandado }}
                </CardContent>
            </Card>
            <Card class="p-2">
                <CardTitle>
                    Rotación
                </CardTitle>
                <CardContent class="text-center">
                    {{ data.rotacion }}%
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
        .get('/invokables/resumen-salidas')
        .then((response) => {
            data.value = response.data;
        })
        .catch((error) => {
            console.error("Error al obtener los datos:", error);
        });
});
</script>
