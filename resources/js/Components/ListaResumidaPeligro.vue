<template>
    <Card>
        <CardTitle class="mt-4 ms-4 text-xl">
            Productos en peligro</CardTitle>
        <CardContent class="m-4">


            <div class="relative overflow-x-auto">
                <p v-if="peligro.length == 0" class="text-gray-400 text-center text-sm">Sin productos en peligro</p>
                <table v-else class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-900 uppercase dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Stock
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Item
                            </th>
                            <th scope="col" class="px-6 py-3">
                            Cantidades
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="stock in peligro" class="bg-white dark:bg-gray-800">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                <a :href="`/stocks/${stock.id}`" class="hover:underline">
                                    Stock #{{stock.id}}
                                </a>
                            </th>
                            <td class="px-6 py-4">
                                {{ stock.item.nombre }}
                            </td>
                            <td class="px-6 py-4 font-semibold">
                                <span class="text-orange-500">{{stock.disponible}}</span> / {{stock.stock_minimo}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </CardContent>
    </Card>
</template>
<script setup>
import Card from './Card.vue';
import CardContent from './CardContent.vue';
import CardTitle from './CardTitle.vue';

defineProps({
    peligro: Array
})
</script>