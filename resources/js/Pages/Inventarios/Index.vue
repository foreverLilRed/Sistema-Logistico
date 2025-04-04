<template>
    <AppLayout>
        <div class="rounded-lg border bg-card text-card-foreground shadow-sm" data-v0-t="card">
            <div class="flex flex-col space-y-1.5 p-6">
                <h3 class="text-2xl font-semibold leading-none tracking-tight">Inventario Mensual 2025</h3>
                <p class="text-sm text-muted-foreground">Cantidades de inventario al inicio y fin de cada mes</p>
            </div>
            <div class="p-6 pt-0">
                <div class="overflow-x-auto">
                    <div class="relative w-full overflow-auto">
                        <table class="w-full caption-bottom text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="h-12 px-4 text-left font-medium text-muted-foreground">Mes</th>
                                    <th class="h-12 px-4 text-right font-medium text-muted-foreground">Inicio</th>
                                    <th class="h-12 px-4 text-right font-medium text-muted-foreground">Ingresos</th>
                                    <th class="h-12 px-4 text-right font-medium text-muted-foreground">Salidas</th>
                                    <th class="h-12 px-4 text-right font-medium text-muted-foreground">Diferencia</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(mes, index) in props.data" :key="index">
                                    <tr class="border-b hover:bg-muted/50 cursor-pointer" @click="toggle(index)">
                                        <td class="p-4 font-medium">{{ mes.mes }}</td>
                                        <td class="p-4 text-right">{{ mes.inicio_inventario }}</td>
                                        <td class="p-4 text-right">{{ mes.ingresos }}</td>
                                        <td class="p-4 text-right">{{ mes.salidas }}</td>
                                        <td class="p-4 text-right">{{ mes.stock_final }}</td>
                                    </tr>

                                    <!-- Acordeón con animación -->
                                    <transition name="fade" mode="out-in">
                                        <tr v-if="openIndex === index" class="bg-muted/10">
                                            <td colspan="5" class="p-4">
                                                <div class="overflow-hidden transition-all duration-300 ease-in-out">
                                                    <table class="w-full text-sm border-separate border-spacing-0">
                                                        <thead>
                                                            <tr class="border-b">
                                                                <th class="p-2 text-left">Almacén</th>
                                                                <th class="p-2 text-right">Stock</th>
                                                                <th class="p-2 text-right">Entradas</th>
                                                                <th class="p-2 text-right">Salidas</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(almacen, i) in mes.almacenes" :key="i" class="border-b">
                                                                <td class="p-2">{{ almacen.almacen }}</td>
                                                                <td class="p-2 text-right">{{ almacen.stock }}</td>
                                                                <td class="p-2 text-right">{{ almacen.entradas }}</td>
                                                                <td class="p-2 text-right">{{ almacen.salidas }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    </transition>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '../../Layouts/AppLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    data: Array
});

const openIndex = ref(null);

function toggle(index) {
    openIndex.value = openIndex.value === index ? null : index;
}
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: all 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-5px);
}
</style>
