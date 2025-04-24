<template>
  <Card>
    <CardTitle class="m-5 text-xl">Segmentación de Items Ingresados</CardTitle>
    <div class="flex flex-wrap md:flex-nowrap items-center gap-3 m-6">
      <input type="date" v-model="filters.inicio"
        class="inline-flex items-center gap-2 whitespace-nowrap rounded-md text-sm ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 w-full md:w-[240px] justify-start text-left font-normal text-muted-foreground">
      <input type="date" v-model="filters.fin"
        class="inline-flex items-center gap-2 whitespace-nowrap rounded-md text-sm ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 w-full md:w-[240px] justify-start text-left font-normal text-muted-foreground">
      <button v-on:click="busquedaSegmentacion"
        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 h-10 px-4 py-2 w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 text-white"><svg
          xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="lucide lucide-search mr-2 h-4 w-4">
          <circle cx="11" cy="11" r="8"></circle>
          <path d="m21 21-4.3-4.3"></path>
        </svg>Buscar</button>
    </div>
    <WhenVisible data="data">
      <div class="grid grid-cols-1 gap-4 p-6">
        <div>
          <WhenVisible data="data">
            <template #fallback>
              <div class="text-center">
                <span class="loading loading-bars"></span>
              </div>
            </template>
            <apexchart width="100%" type="pie" :options="chartOptions" :series="series"></apexchart>
          </WhenVisible>
        </div>

        <div>
          <div class="font-semibold text-sm text-gray-800 mb-4">
            <p>Ingresos Totales:</p>
            <p class="text-center">{{ formatCurrency(totalIngresos) }}</p>
          </div>

          <table class="w-full text-left text-sm border-separate border-spacing-y-1">
            <thead>
              <tr class="text-gray-600">
                <th class="py-1">Item</th>
                <th class="py-1 text-right">Ingresos</th>
                <th class="py-1 text-right">%</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in filteredData" :key="item.item" class="text-gray-800 hover:bg-gray-50 rounded">
                <td class="py-1 px-2">{{ item.item }}</td>
                <td class="py-1 px-2 text-right">{{ formatCurrency(item.ingresos) }}</td>
                <td class="py-1 px-2 text-right">{{ item.porcentaje }}%</td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="border-t border-gray-200 mt-2 text-gray-700">
                <td class="pt-1 font-medium">Total</td>
                <td class="pt-1 font-medium text-right">{{ formatCurrency(totalIngresos) }}</td>
                <td class="pt-1 text-right">100%</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </WhenVisible>
  </Card>

</template>

<script setup>
import { WhenVisible } from '@inertiajs/vue3';
import { onMounted, ref, computed } from 'vue';
import axios from 'axios';
import VueApexCharts from 'vue3-apexcharts';
import Card from './Card.vue';
import CardTitle from './CardTitle.vue';
import CardDescription from './CardDescription.vue';

const apexchart = VueApexCharts;
const data = ref([]);

const filters = ref({
  inicio: '',
  fin: '',
});

function formatDate(date) {
  return new Date(date).toLocaleDateString('es-PE', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
  });
}

const filteredData = computed(() => {
  return data.value.filter(item => item.item !== 'TOTAL');
});

const totalIngresos = computed(() => {
  const total = data.value.find(item => item.item === 'TOTAL');
  return total ? total.ingresos : 0;
});

const series = computed(() => filteredData.value.map(item => item.ingresos));

const chartOptions = computed(() => ({
  labels: filteredData.value.map(item => item.item),
  theme: { mode: 'light' },
  legend: { position: 'bottom' },
  dataLabels: {
    enabled: true,
    formatter: (val) => `${val.toFixed(1)}%`,
  },
  tooltip: {
    y: {
      formatter: val => formatCurrency(val),
    }
  }
}));

function formatCurrency(value) {
  return new Intl.NumberFormat('es-PE', {
    style: 'currency',
    currency: 'PEN',
    minimumFractionDigits: 2,
  }).format(value);
}

function busquedaSegmentacion() {
  axios.post('/invokables/servicios', {
    'servicio': 'Segmentacion',
    'metodo': 'items_ingresados',
    'data': filters.value,
  }).then((response) => {
    data.value = response.data.resultado;
    filters.value = response.data.filtros;
  }).catch((error) => {
    console.error(error);
  });
}

onMounted(() => {
  busquedaSegmentacion();
});
</script>

<style scoped>
.loading-bars {
  display: inline-block;
  width: 40px;
  height: 20px;
  background: linear-gradient(90deg, #ccc 25%, #999 50%, #ccc 75%);
  background-size: 200% 100%;
  animation: loading 1.5s infinite linear;
  border-radius: 4px;
}

@keyframes loading {
  0% {
    background-position: 200% 0;
  }

  100% {
    background-position: -200% 0;
  }
}
</style>
