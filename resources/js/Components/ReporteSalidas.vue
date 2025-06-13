<template>
    <section class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold">Reportes de Salidas</h3>
            <p class="text-sm text-gray-800">
                Movimientos de tipo "Salida" en un rango de fechas específico
            </p>
        </div>

        <div class="flex flex-col md:flex-row items-start md:items-center gap-2">
            <div class="w-full md:w-auto flex flex-col justify-end">
                <label class="text-xs mb-1">Fecha de Inicio</label>
                <input v-model="formulario.fecha_inicio" type="date" class="border rounded px-2 py-1 text-sm" />
            </div>

            <div class="w-full md:w-auto flex flex-col justify-end">
                <label class="text-xs mb-1">Fecha de Fin</label>
                <input v-model="formulario.fecha_fin" type="date" class="border rounded px-2 py-1 text-sm" />
            </div>

            <div class="w-full md:w-auto flex flex-col justify-end">
                <label class="text-xs mb-1 text-white">.</label>
                <button :disabled="buscando" @click="buscarReportes"
                    class="bg-blue-600 hover:bg-blue-700 disabled:opacity-60 disabled:cursor-not-allowed text-white text-sm font-semibold rounded px-4 py-1 transition-all w-full">
                    <span v-if="buscando">Procesando...</span>
                    <span v-else>Buscar</span>
                </button>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
import axios from 'axios';
import { ref } from 'vue';
import { push } from 'notivue';

const formulario = ref({
    fecha_inicio: '',
    fecha_fin: ''
});

const buscando = ref(false);

async function buscarReportes() {
    push.info('Generando reporte de salidas...');
    axios.post('/reportes/salidas', {
        inicio: formulario.value.fecha_inicio,
        fin: formulario.value.fecha_fin
    }, {
        responseType: 'blob'
    })
        .then(response => {
            const blob = new Blob([response.data], { type: response.headers['content-type'] });
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'reporte_salidas.xlsx';
            link.click();
            push.success('Reporte generado exitosamente. Se descargará automáticamente.');
        })
        .catch(error => {
            if (error.response?.status === 500) {
                const reader = new FileReader();
                reader.onload = () => {
                    try {
                        if (typeof reader.result === 'string') {
                            const json = JSON.parse(reader.result);
                            console.error('Error del servidor:', json.message || json);
                            push.error('Error al generar el reporte: ' + (json.message || 'Error desconocido'));
                        } else {
                            console.error('Respuesta no JSON:', reader.result);
                            push.error('Error al generar el reporte: Respuesta no válida del servidor');
                        }
                    } catch (e) {
                        console.error('Respuesta no JSON:', reader.result);
                        push.error('Error al generar el reporte: Respuesta no válida del servidor');

                    }
                };
                reader.readAsText(error.response.data);
                
            } else {
                console.error('Error al generar el reporte:', error);
            }
        })
        .finally(() => {
            buscando.value = false;
        });
}
</script>
