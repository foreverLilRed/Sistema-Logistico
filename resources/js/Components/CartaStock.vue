<template>
    <div class="rounded-lg border bg-white text-gray-800 shadow-md">
      <div class="flex items-center gap-3 p-6 border-b">
        <h3 class="text-2xl font-semibold tracking-tight text-primary">Stock #{{ stock.id }}</h3>
        <p class="border font-bold border-gray-700 text-gray-700 rounded-full px-2 py-0.5 text-xs">
          {{ stock.unidad.nombre }}
        </p>
      </div>
      <div class="p-6 pt-4 space-y-4">
        <div class="flex justify-between items-center text-sm">
          <span class="font-medium">Stock Total:</span>
          <span class="font-bold text-primary">{{ stock.stock_total }}</span>
        </div>
        <div class="flex justify-between items-center text-sm">
          <span class="font-medium">Stock Disponible:</span>
          <span class="font-bold text-green-600">{{ stock.stock_disponible }}</span>
        </div>
        <div class="flex justify-between items-center text-sm">
          <span class="font-medium">Stock Mínimo:</span>
          <span class="text-gray-500">{{ stock.stock_minimo }}</span>
        </div>
  
        <div class="flex justify-between items-center text-sm pt-2 border-t">
          <span class="font-medium">Precio Unitario:</span>
          <span class="text-blue-600 font-semibold">S/.{{ stock.costo_unitario.toFixed(2) }}</span>
        </div>
        <div class="flex justify-between items-center text-sm">
          <span class="font-medium">Costo Total:</span>
          <span class="text-purple-600 font-semibold">S/.{{ stock.costo_total.toFixed(2) }}</span>
        </div>
  
        <div class="pt-4">
          <div class="flex justify-between items-center mb-2">
            <span class="text-sm font-medium">Área de mayor demanda:</span>
            <div class="inline-flex items-center rounded-full bg-yellow-100 text-yellow-800 border border-yellow-300 px-2.5 py-0.5 text-xs font-semibold">
              {{stock.mayor_demandante?.area}}
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup lang="ts">
  import { Stock } from '../types/Stock';
  
  defineProps<{
    stock: Stock,
  }>();
  </script>
  