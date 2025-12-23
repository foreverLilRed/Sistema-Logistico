<template>
    <AppLayout>
        <h1 class="text-2xl font-semibold">Sección de Reportes</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <ReporteSalidas/>
            <ReporteEntradas/>
            <ReporteConsolidadoQR/>
        </div>

    </AppLayout>
</template>
<script setup lang="ts">
import ReporteConsolidadoQR from '../../Components/ReporteConsolidadoQR.vue';
import ReporteEntradas from '../../Components/ReporteEntradas.vue';
import ReporteSalidas from '../../Components/ReporteSalidas.vue';
import AppLayout from '../../Layouts/AppLayout.vue';

</script>