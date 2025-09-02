<template>
    <section class="mt-4 gap-4">
        <div>
            <h3 class="text-lg font-semibold">Consolidado de QR</h3>
            <p class="text-sm text-gray-800">
                Excel que contiene todos los QR de los items de la clasificación "Equipamiento laboral"
            </p>
        </div>

        <div class="w-full md:w-auto flex flex-col justify-end">
                <label class="text-xs mb-1 text-white">.</label>
                <button :disabled="buscando" @click="buscarReportes"
                    class="bg-blue-600 hover:bg-blue-700 disabled:opacity-60 disabled:cursor-not-allowed text-white text-sm font-semibold rounded px-4 py-2 transition-all w-full">
                    <span v-if="buscando">Procesando...</span>
                    <span v-else>Buscar</span>
                </button>
            </div>
    </section>
</template>

<script setup lang="ts">
import axios from 'axios';
import { ref } from 'vue';
import { push } from 'notivue';

const buscando = ref(false);

async function buscarReportes() {
    const notificacion = push.promise('Generando reporte de salidas...');	
    axios.get('/reportes/consolidado-qr', {
        responseType: 'blob'
    })
        .then(response => {
            const blob = new Blob([response.data], { type: response.headers['content-type'] });
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'consolidado_qr.xlsx';
            link.click();
            notificacion.success('Reporte generado exitosamente. Se descargará automáticamente.');
        })
        .catch(error => {
            if (error.response?.status === 500) {
                const reader = new FileReader();
                reader.onload = () => {
                    try {
                        if (typeof reader.result === 'string') {
                            const json = JSON.parse(reader.result);
                            console.error('Error del servidor:', json.message || json);
                            notificacion.error('Error al generar el reporte: ' + (json.message || 'Error desconocido'));
                        } else {
                            console.error('Respuesta no JSON:', reader.result);
                            notificacion.error('Error al generar el reporte: Respuesta no válida del servidor');
                        }
                    } catch (e) {
                        console.error('Respuesta no JSON:', reader.result);
                        notificacion.error('Error al generar el reporte: Respuesta no válida del servidor');

                    }
                };
                reader.readAsText(error.response.data);
                
            } else {
                notificacion.error('Error al generar el reporte: Contactar al administrador');
                console.error('Error al generar el reporte:', error);
            }
        })
        .finally(() => {
            buscando.value = false;
        });
}
</script>
