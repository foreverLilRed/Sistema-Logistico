<template>
    <div class="consumo-chart">
        <div id="chart">
            <apexchart type="bar" height="350" :options="chartOptions" :series="series"></apexchart>
        </div>
    </div>
</template>

<script>
import VueApexCharts from 'vue3-apexcharts'

export default {
    name: 'ConsumoPorAreaChart',
    components: {
        apexchart: VueApexCharts
    },
    props: {
        data: {
            type: Array,
            required: true,
            default: () => []
        },
        title: {
            type: String,
            default: 'Consumo por Área'
        }
    },
    data() {
        return {
            chartOptions: {
                chart: {
                    type: 'bar',
                    toolbar: {
                        show: false
                    },
                    fontFamily: 'Inter, sans-serif',
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '60%',
                        borderRadius: 8,
                        dataLabels: {
                            position: 'top'
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        fontWeight: 'bold',
                        colors: ['#FFFFFF'] 
                    },
                    offsetY: -20,
                    formatter: function (val) {
                        return val
                    },
                    background: {
                        enabled: false
                    }
                },
                stroke: {
                    show: false
                },
                xaxis: {
                    categories: this.data.map(item => item.area),
                    labels: {
                        style: {
                            fontFamily: 'Inter, sans-serif',
                            fontWeight: 600
                        }
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            fontFamily: 'Inter, sans-serif'
                        }
                    },
                    axisBorder: {
                        show: false
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#000000']
                },
                colors: ['#000000'],
                tooltip: {
                    style: {
                        fontFamily: 'Inter, sans-serif'
                    },
                    y: {
                        formatter: function (val) {
                            return val + " unidades"
                        }
                    }
                }
            }
        }
    },
    computed: {
        series() {
            return [{
                name: 'Consumo',
                data: this.data.map(item => item.consumo)
            }]
        }
    }
}
</script>