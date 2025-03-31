<template>
    <AppLayout>
        <div class="grid grid-cols-4 gap-2">
            <Card class="p-2">
                <CardTitle>
                    Fecha de ingreso de mes
                </CardTitle>
                <CardContent class="text-center">
                    {{ fecha }}
                </CardContent>
            </Card>
            <Card class="p-2">
                <CardTitle>
                    Tasa de cumplimiento
                </CardTitle>
                <CardContent class="text-center">
                    {{ porcentaje }}
                </CardContent>
            </Card>
            <Card class="p-2">
                <CardTitle>
                    Ingresos del mes
                </CardTitle>
                <CardContent class="text-center">
                    {{ rotaciones }}
                </CardContent>
            </Card>
            <Card class="p-2">
                <CardTitle>
                    Fuera de Fecha
                </CardTitle>
                <CardContent class="text-center">
                    {{ fuera_de_fecha }}
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
<script setup>
import Card from '../../Components/Card.vue';
import CardContent from '../../Components/CardContent.vue';
import CardDescription from '../../Components/CardDescription.vue';
import CardTitle from '../../Components/CardTitle.vue';
import AppLayout from '../../Layouts/AppLayout.vue';

defineProps({
    fecha: Object,
    rotaciones: Object,
    meta: Object,
    porcentaje: Object,
    fuera_de_fecha: Object
})

</script>