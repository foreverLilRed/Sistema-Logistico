<template>
    <Card>
        <CardTitle class="m-5 text-xl">Segmentación por Categorías</CardTitle>
        <WhenVisible data="data">
        <template #fallback>
            <div class="text-center">
                <span class="loading loading-bars"></span>
            </div>
        </template>
        <div class="p-6">
            <div class="grid grid-cols-1 gap-8">
                <div>
                    <apexchart width="100%" type="pie" :options="chartOptions" :series="series"></apexchart>
                </div>
                <div>
                    <div class="font-semibold text-sm text-gray-800 mb-4">
                        <p>Costo Promedio Ponderado:</p>
                        <p class="text-center">S/ {{ data?.costo_promedio_ponderado ?? '-' }}</p>
                    </div>

                    <table class="w-full text-left text-sm border-separate border-spacing-y-1">
                        <thead>
                            <tr class="text-gray-600">
                                <th class="py-1">Categoría</th>
                                <th class="py-1">Cantidad</th>
                                <th class="py-1">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in data?.segmentacion ?? []" :key="item.categoria"
                                class="text-gray-800 hover:bg-gray-50 rounded">
                                <td class="py-1 px-2">{{ item.categoria }}</td>
                                <td class="py-1 px-2">{{ item.total_stock }}</td>
                                <td class="py-1 px-2">{{ item.porcentaje }}%</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-gray-200 mt-2 text-gray-700">
                                <td class="pt-1 font-medium">Total</td>
                                <td class="pt-1 font-medium">{{ data?.total ?? '-' }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </WhenVisible>
    </Card>
</template>

<script setup>
import { ref, computed } from 'vue'
import axios from 'axios'
import VueApexCharts from 'vue3-apexcharts'
import { WhenVisible } from '@inertiajs/vue3'
import Card from './Card.vue';
import CardTitle from './CardTitle.vue';

const data = ref(null)

axios.get('/invokables/segmentacion-categorias')
    .then(response => {
        data.value = response.data
    })
    .catch(error => {
        console.error('Error fetching data:', error)
    })

const series = computed(() => data.value?.segmentacion.map(c => c.total_stock) ?? [])

const chartOptions = computed(() => ({
    chart: {
        type: 'pie'
    },
    labels: data.value?.segmentacion.map(c => c.categoria) ?? [],
    legend: {
        position: 'bottom'
    },
    colors: ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#3b82f6'],
    tooltip: {
        y: {
            formatter: (val) => `${val} items`
        }
    },
    dataLabels: {
        formatter: function (val) {
            return val.toFixed(1) + "%"
        }
    }
}))
</script>

<script>
export default {
    components: {
        apexchart: VueApexCharts
    }
}
</script>