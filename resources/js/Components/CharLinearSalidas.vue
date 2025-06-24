<template>
    <div>
      <apexchart type="line" height="350" :options="chartOptions" :series="series" />
    </div>
  </template>
  
  <script>
  import { computed } from 'vue'
  import VueApexCharts from 'vue3-apexcharts'
  
  export default {
    name: 'LineChart',
    components: {
      apexchart: VueApexCharts
    },
    props: {
      datos: {
        type: Array,
        required: true
      }
    },
    setup(props) {
      const series = computed(() => [
        {
          name: 'Total',
          data: props.datos.map(item => parseFloat(item.total))
        }
      ])
  
      const chartOptions = computed(() => ({
        chart: {
          id: 'line-chart'
        },
        xaxis: {
          categories: props.datos.map(item => item.grupo),
          labels: {
            rotate: -45
          }
        },
        stroke: {
          curve: 'straight',
          width: 3,
          colors: ['#28a745']
        },
        colors: ['#28a745'],
        dataLabels: {
          enabled: true
        },
        tooltip: {
          y: {
            formatter: val => `${val} items`
          }
        }
      }))
  
      return {
        series,
        chartOptions
      }
    }
  }
  </script>
  