<template>
    <AppLayout>
        <form @submit.prevent="buscarComprobantes">
            <div class="flex items-center gap-x-3">
                <div class="flex-1">
                    <label for="tipo-comprobante"
                        class="block text-xs font-semibold text-gray-700 mb-1 tracking-wide">TIPO
                        DE COMPROBANTE</label>
                    <div class="relative">
                        <select id="tipo-comprobante" required v-model="form.tipo_documento"
                            class="block w-full px-3 py-2 text-sm font-light text-gray-900 bg-white border border-gray-300 rounded-sm focus:ring-1 focus:ring-black focus:border-black appearance-none">
                            <option selected value="" disabled>Seleccione un tipo</option>
                            <option value="FACTURA">Factura</option>
                            <option value="BOLETA">Boleta</option>
                            <option value="RECIBO">Recibo</option>
                            <option value="OTRO">Otro</option>
                        </select>
                    </div>
                </div>
                <div class="flex-1">
                    <label for="numero-comprobante"
                        class="block text-xs text-gray-700 mb-1 font-semibold tracking-wide">NÚMERO DE
                        COMPROBANTE</label>
                    <input type="text" v-model="form.numero_comprobante" required id="numero-comprobante"
                        placeholder="Ej: F001-000123"
                        class="block w-full px-3 py-2 text-sm font-light text-gray-900 bg-white border border-gray-300 rounded-sm focus:ring-1 focus:ring-black focus:border-black">
                </div>
                <button type="submit" :disabled="form.processing"
                    class="px-3 py-2 bg-black text-white text-xs font-semibold tracking-wide rounded hover:bg-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-500">
                    BUSCAR
                </button>
            </div>
        </form>
        <h1 class="text-center mt-6" v-if="comprobantes == null">Sin comprobantes a mostrar</h1>
        <div v-else class="overflow-x-auto rounded-md border-[1px] bg-white mt-6">
            <table class="w-full font-sans text-sm">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th scope="col" class="py-4 pl-6 pr-3 text-left font-light text-gray-600 text-sm tracking-wide">
                            ÍTEM</th>
                        <th scope="col" class="py-4 px-3 text-center font-light text-gray-600 text-sm tracking-wide">
                            UNIDAD</th>
                        <th scope="col" class="py-4 px-3 text-right font-light text-gray-600 text-sm tracking-wide">
                            CANTIDAD</th>
                        <th scope="col"
                            class="py-4 pl-3 pr-6 text-right font-light text-gray-600 text-sm tracking-wide">PRECIO</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="registro in comprobantes" :key="registro.id"
                        class="hover:bg-gray-50 transition-colors duration-200 border-b border-gray-100 last:border-0">
                        <td class="py-4 pl-6 pr-3 font-normal text-gray-700">{{ registro.item }}</td>
                        <td class="py-4 px-3 text-center text-gray-500">{{ registro.unidad }}</td>
                        <td class="py-4 px-3 text-right text-gray-700">{{ registro.cantidad }}</td>
                        <td class="py-4 pl-3 pr-6 text-right font-medium text-gray-900">S/. {{ registro.total }}</td>
                    </tr>
                    <tr class="bg-gray-50 border-t border-gray-200 font-semibold text-gray-800">
                        <td class="py-4 pl-6 pr-3 text-left" colspan="3">TOTAL GENERAL</td>
                        <td class="py-4 pl-3 pr-6 text-right">S/. {{ total }}</td>
                    </tr>
                </tbody>
            </table>

        </div>

    </AppLayout>
</template>
<script setup>
import AppLayout from '../../Layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { push } from 'notivue';

const form = useForm({
    tipo_documento: '',
    numero_comprobante: ''
})

const props = defineProps({
    comprobantes: Array,
    total: Number,
})

function buscarComprobantes() {
    const notificacion = push.promise('Buscando comprobantes', {
        message: 'Por favor espere...',
        type: 'info',
    });
    router.visit('/comprobantes', {
        method: 'get',
        data: {
            tipo_documento: form.tipo_documento,
            numero_comprobante: form.numero_comprobante,
        },
        onSuccess: (page) => {
            notificacion.resolve({
                title: 'Comprobantes encontrados',
                message: 'Se encontraron ' + page.props.comprobantes.length + ' comprobantes',
            });
        },
        onError: (errors) => {
            if (errors.error) {
                notificacion.reject({
                    title: 'Error al buscar',
                    message: errors.error,
                });
            }
        },
        onFinish: () => {
            form.reset('numero_comprobante');
        },
    });
}


</script>