<template>
    <form @submit.prevent="saveAlmacen">
        <div class="grid md:grid-cols-1 grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-sm font-medium leading-none">Unidad</label>
                <SelectorUnidad v-model="formStock.unidad_id" />
                <span v-if="errors.unidad_id" class="text-red-500 text-xs" v-for="(error, index) in errors.unidad_id"
                    :key="index">
                    {{ error }}
                </span>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium leading-none">Item (Producto)</label>
                <SelectorItem v-model="formStock.item_id" />
                <span v-if="errors.item_id" class="text-red-500 text-xs" v-for="(error, index) in errors.item_id"
                    :key="index">
                    {{ error }}
                </span>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium leading-none">Almacén</label>
                <SelectorAlmacen v-model="formStock.almacen_id" />
                <span v-if="errors.almacen_id" class="text-red-500 text-xs" v-for="(error, index) in errors.almacen_id"
                    :key="index">
                    {{ error }}
                </span>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Stock mínimo</label>
                <input v-model="formStock.stock_minimo" type="number" step="0.01"
                    class="w-full border border-input h-8 bg-background px-3 py-2 text-sm rounded-md">
                    <span v-if="errors.stock_minimo" class="text-red-500 text-xs" v-for="(error, index) in errors.stock_minimo"
                    :key="index">
                    {{ error }}
                </span>
            </div>
        </div>
        <button :disabled="loading" class="btn btn-success btn-block mt-4">
            {{ loading ? "Guardando..." : "Guardar Stock" }}
        </button>
    </form>
</template>
<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { defaultStockForm, StockForm } from '../types/Stock';
import { ref } from 'vue';
import { push } from 'notivue';
import axios from 'axios';
import SelectorUnidad from './SelectorUnidad.vue';
import SelectorAlmacen from './SelectorAlmacen.vue';
import SelectorItem from './SelectorItem.vue';

const emit = defineEmits(['close', 'saved']);
const formStock = useForm<StockForm>(defaultStockForm());

const errors = ref<{ [key: string]: string }>({});
const loading = ref(false);

const saveAlmacen = async () => {
    loading.value = true;
    errors.value = {};
    const notification = push.promise("Guardando almacén...");

    try {
        const response = await axios.post(route('stocks.store'), formStock);
        notification.resolve(response.data.success);
        formStock.reset();
        emit('saved');
    } catch (error: any) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors;
            notification.reject({
                title: 'Errores de validación',
            });
        } else {
            notification.reject({
                title: 'Error al guardar',
                message: error.response?.data?.error || 'Ocurrió un problema inesperado.',
            });
        }
    } finally {
        loading.value = false;
    }
};

</script>