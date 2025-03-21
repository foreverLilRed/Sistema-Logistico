<template>
    <div class="relative">
        <button @click="togglePopover" class="w-full px-4 py-1 bg-black text-white text-sm font-medium rounded-md shadow-md transition active:scale-95 hover:bg-gray-800 inline-flex items-center justify-between">#{{ stock.id }}</button>
        <transition name="fade">
            <div v-if="isOpen"
                class="absolute top-12 left-1/2 transform -translate-x-1/2 w-80 bg-white shadow-xl rounded-lg p-4 border border-gray-300 z-50"
                role="dialog">
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-lg font-semibold text-gray-800">Stock #{{ stock.id }}</h3>
                    <button @click="togglePopover" class="text-gray-500 hover:text-gray-700">
                        ✖
                    </button>
                </div>
                <div class="mt-3 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-gray-600">📦 Producto:</span>
                        <span class="text-gray-800 font-semibold">{{ stock.item.nombre }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="font-medium text-gray-600">🏢 Almacén:</span>
                        <span class="text-blue-600 font-semibold">{{ stock.almacen.nombre }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="font-medium text-gray-600">📏 Unidad:</span>
                        <span class="text-purple-600 font-semibold">{{ stock.unidad.nombre }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-center mt-2">
                        <div class="bg-green-100 text-green-700 p-2 rounded-lg">
                            <span class="text-sm font-medium">Total</span>
                            <p class="text-xl font-bold">{{ stock.stock_total }}</p>
                        </div>
                        <div class="bg-yellow-100 text-yellow-700 p-2 rounded-lg">
                            <span class="text-sm font-medium">Disponible</span>
                            <p class="text-xl font-bold">{{ stock.stock_disponible }}</p>
                        </div>
                        <div class="bg-red-100 text-red-700 p-2 rounded-lg col-span-2">
                            <span class="text-sm font-medium">Mínimo</span>
                            <p class="text-xl font-bold">{{ stock.stock_minimo }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </transition>
    </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import type { Stock } from "../types/Stock";

defineProps<{ stock: Stock }>();

const isOpen = ref(false);
const togglePopover = () => {
    isOpen.value = !isOpen.value;
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease-in-out;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>