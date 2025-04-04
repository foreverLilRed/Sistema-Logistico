<template>
    <AppLayout>
        Inventarios aca
        
        <!--Esta parte es del acordeon-->

        <div class="accordion-item active" id="payment-basic">
            <button class="accordion-toggle inline-flex items-center gap-x-4 text-start"
                aria-controls="payment-basic-collapse" aria-expanded="true">
                <span
                    class="icon-[tabler--plus] accordion-item-active:hidden text-base-content size-4.5 block shrink-0"></span>
                <span
                    class="icon-[tabler--minus] accordion-item-active:block text-base-content size-4.5 hidden shrink-0"></span>
                When is payment taken for my order?
            </button>
            <div id="payment-basic-collapse"
                class="accordion-content w-full overflow-hidden transition-[height] duration-300"
                aria-labelledby="payment-basic" role="region">
                <div class="px-5 pb-4">
                    <p class="text-base-content/80 font-normal">
                        Payment is taken during the checkout process when you pay for your order. The order number
                        that appears on the
                        confirmation screen indicates payment has been successfully processed.
                    </p>
                </div>
            </div>
        </div>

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
                                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                    <th
                                        class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                                        Mes</th>
                                    <th
                                        class="h-12 px-4 align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0 text-right">
                                        Inicio de Mes</th>
                                    <th
                                        class="h-12 px-4 align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0 text-right">
                                        Ingresos</th>
                                    <th
                                        class="h-12 px-4 align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0 text-right">
                                        Salidas</th>
                                    <th
                                        class="h-12 px-4 align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0 text-right">
                                        Diferencia</th>
                                </tr>
                            </thead>
                            <tbody class="[&_tr:last-child]:border-0">
                                <template v-for="mes in data">
                                    <tr
                                        class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                        <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0 font-medium">
                                            {{ mes.mes }}
                                        </td>
                                        <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0 text-right">
                                            {{ mes.inicio_inventario }}
                                        </td>
                                        <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0 text-right">
                                            {{ mes.ingresos }}
                                        </td>
                                        <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0 text-right">
                                            {{ mes.salidas }}
                                        </td>
                                        <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0 text-right">
                                            {{ mes.stock_final }}
                                        </td>
                                    </tr>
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
import axios from 'axios';
import AppLayout from '../../Layouts/AppLayout.vue';
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
    data: Array
});

</script>