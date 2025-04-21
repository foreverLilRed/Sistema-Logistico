<template>
    <AppLayout>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="md:col-span-3">
                <div class="flex flex-col space-y-1.5 p-2">
                    <h3 class="text-2xl font-semibold leading-none tracking-tight">{{ item.nombre }}</h3>
                    <p class="text-sm text-muted-foreground">ID: {{ item.id }} | Categoría: {{ item.categoria.nombre }}
                    </p>
                </div>
                <div class="p-2 mb-4">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-grow">
                            {{ item.descripcion ?? 'Sin descripcion proporcionada' }}
                        </div>
                    </div>
                </div>
                <div v-for="stock in stocks">
                    <CartaStock :stock="stock" :key="stock.id" />
                </div>
            </div>
            <div class="md:col-span-2">
                <Card class="p-3">
                    <CardTitle class="text-lg">
                        Ultimos movimientos
                    </CardTitle>
                    <CardDescription>
                        Ultimos movimientos de stock del producto
                    </CardDescription>
                    <CardContent>
                        <div class="relative w-full overflow-auto">
                            <table class="w-full caption-bottom text-sm">
                                <thead class="[&amp;_tr]:border-b bg-slate-50">
                                    <tr
                                        class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                        <th
                                            class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&amp;:has([role=checkbox])]:pr-0">
                                            Tipo</th>
                                            <th
                                            class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&amp;:has([role=checkbox])]:pr-0">
                                            Fecha</th>
                                        <th
                                            class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&amp;:has([role=checkbox])]:pr-0">
                                            Cantidad</th>
                                    </tr>
                                </thead>
                                <tbody class="[&amp;_tr:last-child]:border-0">
                                    <tr v-for="movimiento in movimientos" :key="movimiento.id"
                                        class="border-b data-[state=selected]:bg-muted hover:bg-slate-50 transition-colors">
                                        <td class="p-4 align-middle [&amp;:has([role=checkbox])]:pr-0 flex items-center">
                                            <TipoMovimientoBadge :type="movimiento.movible.tipo"/>
                                            <TipoMovimientoSvg :status="movimiento.movible.tipo"/>
                                        </td>
                                        <td class="p-4 align-middle [&amp;:has([role=checkbox])]:pr-0">{{movimiento.fecha}}</td>
                                        <td class="p-4 align-middle [&amp;:has([role=checkbox])]:pr-0">{{movimiento.monto}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
<script setup lang="ts">
import Card from '../../Components/Card.vue';
import CardContent from '../../Components/CardContent.vue';
import CardDescription from '../../Components/CardDescription.vue';
import CardTitle from '../../Components/CardTitle.vue';
import CartaStock from '../../Components/CartaStock.vue';
import TipoMovimientoBadge from '../../Components/TipoMovimientoBadge.vue';
import TipoMovimientoSvg from '../../Components/TipoMovimientoSvg.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Item } from '../../types/Item';
import { Movimiento } from '../../types/Movimiento';
import { Stock } from '../../types/Stock';

defineProps<{
    item: Item,
    stocks: Stock[],
    movimientos: Movimiento<any>[]
}>();
</script>