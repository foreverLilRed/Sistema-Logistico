<script setup>
import { watch, ref } from 'vue';
import TablaMovimientos from '../../Components/TablaMovimientos.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import EditarStock from '../../Components/EditarStock.vue';

const props = defineProps({
    stock: {
        type: Object,
        required: true,
    },
    movimientos: {
        type: Object,
        required: true,
    },
})

const paginacion_movimientos = ref(5)
const fechas_movimientos = ref({
    inicio: null,
    fin: null,
});

const cargando = ref(false);

function consultarMovimientos() {
    router.visit(`/stocks/${props.stock.id}`, {
        method: 'get',
        data: {
            movimientos: paginacion_movimientos.value,
            inicio: fechas_movimientos.value.inicio,
            fin: fechas_movimientos.value.fin,
        },
        only: ['movimientos'],
        preserveState: true,
        preserveScroll: true,
        onStart: () => cargando.value = true,
        onFinish: () => cargando.value = false,
    });

}

watch(fechas_movimientos, (newValue) => {
    if (newValue.inicio && newValue.fin) {
        consultarMovimientos();
    }
}, { deep: true }); 

</script>
<template>
    <AppLayout>
        <div class="stock-container">
            <div class="stock-card">
                <div class="stock-header">
                    <div class="title-section">
                        <a :href="`/items/${stock.item.id}`" class="stock-title cursor-pointer hover:underline">{{ stock.item.nombre ?? '--' }}</a>
                        <div class="stock-category">
                            <span class="category-badge">{{ stock.item.categoria.nombre ?? '--' }}</span>
                        </div>
                    </div>
                    <EditarStock :stock="stock"/>
                    <div class="stock-meta">
                        <span class="meta-item">Creado: {{ stock.item.creacion ?? '--' }}</span>
                        <span class="meta-divider">|</span>
                        <span class="meta-item">Actualizado: {{ stock.item.actualizacion ?? '--' }}</span>
                    </div>
                </div>

                <div class="stock-body">
                    <div class="description-section">
                        <h3 class="section-title">DESCRIPCIÓN</h3>
                        <p class="description-text">{{ stock.item.descripcion ?? '--' }}</p>
                    </div>

                    <div class="info-grid">
                        <div class="info-item">
                            <h4 class="info-label">ALMACÉN</h4>
                            <p class="info-value">{{ stock.almacen.nombre ?? '--' }}</p>
                            <p class="info-subvalue">{{ stock.almacen.direccion ?? '--' }}</p>
                        </div>

                        <div class="info-item">
                            <h4 class="info-label">UNIDAD</h4>
                            <p class="info-value">{{ stock.unidad.nombre || '--' }}</p>
                        </div>

                        <div class="info-item">
                            <h4 class="info-label">MAYOR DEMANDANTE</h4>
                            <p class="info-value">{{ stock.mayor_demandante?.area || '--' }}</p>
                            <p class="info-subvalue">{{ stock.mayor_demandante?.encargado || '--' }}</p>
                        </div>
                    </div>

                    <div class="stats-grid">
                        <div class="stat-item">
                            <h4 class="stat-label">STOCK TOTAL</h4>
                            <p class="stat-value">{{ stock.stock_total ?? '--' }}</p>
                        </div>

                        <div class="stat-item">
                            <h4 class="stat-label">STOCK DISPONIBLE</h4>
                            <p class="stat-value">{{ stock.stock_disponible ?? '--' }}</p>
                        </div>

                        <div class="stat-item">
                            <h4 class="stat-label">STOCK MÍNIMO</h4>
                            <p class="stat-value warning">{{ stock.stock_minimo ?? '--' }}</p>
                        </div>

                        <div class="stat-item">
                            <h4 class="stat-label">COSTO TOTAL</h4>
                            <p class="stat-value">S/. {{ stock.costo_total.toFixed(2) ?? '--' }}</p>
                        </div>

                        <div class="stat-item">
                            <h4 class="stat-label">COSTO UNITARIO</h4>
                            <p class="stat-value">S/. {{ stock.costo_unitario.toFixed(2) ?? '--' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="filters-container">
            <div class="filter-group">
                <label class="filter-label">Mostrar:</label>
                <select @change="consultarMovimientos" v-model="paginacion_movimientos" class="filter-select">
                    <option value="1">1</option>
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>

            <div class="filter-group">
                <label class="filter-label">Rango de fechas:</label>
                <div class="date-inputs">
                    <input type="date" v-model="fechas_movimientos.inicio" class="date-input">
                    <span class="date-separator">-</span>
                    <input type="date" v-model="fechas_movimientos.fin" class="date-input">
                </div>
            </div>
        </div>
        <TablaMovimientos :cargando="cargando" :movimientos="movimientos.data" :con-stock="false" />
    </AppLayout>
</template>
<style scoped>
.stock-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 10px;
}

.stock-card {
    background-color: white;
    border-radius: 8px;
    overflow: hidden;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    color: #222;
}

.stock-header {
    padding: 24px 0;
    border-bottom: 1px solid #eee;
}

.title-section {
    display: flex;
    align-items: center;
    gap: 16px;
}

.stock-title {
    margin: 0;
    font-size: 28px;
    font-weight: 600;
    color: #000;
}

.stock-category {
    display: inline-block;
}

.category-badge {
    background-color: #f5f5f5;
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 12px;
    font-weight: 500;
    color: #555;
}

.stock-meta {
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 13px;
    color: #666;
}

.meta-divider {
    color: #ddd;
}

.stock-body {
    padding: 24px 0;
}

.description-section {
    margin-bottom: 32px;
}

.section-title {
    margin: 0 0 12px 0;
    font-size: 12px;
    font-weight: 600;
    color: #666;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.description-text {
    margin: 0;
    font-size: 15px;
    line-height: 1.6;
    color: #333;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
    margin-bottom: 32px;
}

.info-item {
    padding: 0;
}

.info-label {
    margin: 0 0 8px 0;
    font-size: 12px;
    font-weight: 600;
    color: #666;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.info-value {
    margin: 0;
    font-size: 16px;
    font-weight: 500;
    color: #000;
}

.info-subvalue {
    margin: 4px 0 0 0;
    font-size: 14px;
    color: #666;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 16px;
}

.stat-item {
    padding: 0;
}

.stat-label {
    margin: 0 0 8px 0;
    font-size: 12px;
    font-weight: 600;
    color: #666;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.stat-value {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    color: #000;
}

.stat-value.warning {
    color: #d32f2f;
}

@media (max-width: 768px) {

    .info-grid,
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .stock-title {
        font-size: 24px;
    }
}

.filters-container {
    display: flex;
    align-items: center;
    gap: 24px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    padding: 12px 0;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 12px;
}

.filter-label {
    font-size: 13px;
    font-weight: 500;
    color: #555;
    white-space: nowrap;
}

.filter-select {
    appearance: none;
    background-color: white;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    padding: 8px 32px 8px 12px;
    font-size: 14px;
    color: #333;
    cursor: pointer;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 8px center;
    background-size: 16px;
    transition: border-color 0.2s;
    min-width: 80px;
}

.filter-select:focus {
    outline: none;
    border-color: #888;
    box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.05);
}

.date-inputs {
    display: flex;
    align-items: center;
    gap: 8px;
}

.date-input {
    appearance: none;
    background-color: white;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 14px;
    color: #333;
    transition: border-color 0.2s;
    min-width: 140px;
}

.date-input:focus {
    outline: none;
    border-color: #888;
    box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.05);
}

.date-separator {
    color: #999;
    font-weight: 500;
}

/* Estilos para navegadores WebKit (Chrome, Safari) */
input[type="date"]::-webkit-calendar-picker-indicator {
    opacity: 0.6;
    cursor: pointer;
}

input[type="date"]::-webkit-inner-spin-button,
input[type="date"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Estilos para Firefox */
input[type="date"]::-moz-focus-inner {
    border: 0;
    padding: 0;
}

/* Estilos para Edge */
input[type="date"]::-ms-clear {
    display: none;
}

@media (max-width: 600px) {
    .filters-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }

    .filter-group {
        width: 100%;
    }

    .date-input {
        flex: 1;
    }
}
</style>