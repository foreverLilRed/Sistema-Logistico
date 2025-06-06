<template>
    <AppLayout>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="">
                <div class="flex justify-between items-center">
                    <h2 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white underline">Área existentes</h2>
                    <CrearArea />
                </div>
                <ul class="max-w-md space-y-1 text-gray-500 list-disc list-inside dark:text-gray-400">
                    <li v-for="area in areas">
                        {{area.nombre}}
                    </li>
                </ul>
            </div>
            <div class="sm:col-span-2">
                <CrearUsuario :areas="areas"/>
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-4">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">
                                    Encargado
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Area
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="usuario in usuarios" :key="usuario.id" class="bg-white dark:bg-gray-800">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ usuario.encargado }}
                                </th>
                                <td class="px-6 py-4">
                                    {{ usuario.area }}
                                </td>
                                <td class="px-6 py-4">
                                    <EditarUsuarioLocal :key="usuario.id" :areas="areas" :solicitante="usuario" />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

    </AppLayout>
</template>
<script setup lang="ts">
import { onMounted, ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import CrearArea from '../../Components/CrearArea.vue';
import { Solicitante } from '../../types/Solicitante';
import EditarUsuarioLocal from '../../Components/EditarUsuarioLocal.vue';
import { Area } from '../../types/Area';
import CrearUsuario from '../../Components/CrearUsuario.vue';

const props = defineProps<{
    areas: Area[],
    usuarios: Solicitante[]
}>()

</script>
