<template>
    <div class="relative" ref="dropdownContainer">
        <div v-if="visible && similares.length > 0"
            class="absolute z-10 mt-1 w-full bg-white border border-gray-300 rounded shadow-md max-h-[120px] overflow-y-auto">
            <ul>
                <li v-for="item in similares" :key="item.id"
                    class="px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-default">
                    {{ item.nombre }}
                </li>
            </ul>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import axios from 'axios'

const props = defineProps<{
    consulta: string
}>()

const similares = ref<Array<{ id: number; nombre: string }>>([])
const visible = ref(false)
const dropdownContainer = ref<HTMLElement | null>(null)

const buscarSimilares = async (nombre: string) => {
    if (!nombre || nombre.trim().length < 2) {
        similares.value = []
        visible.value = false
        return
    }

    try {
        const response = await axios.get('/items/busqueda-similares', {
            params: { nombre }
        })
        similares.value = response.data
        visible.value = similares.value.length > 0
    } catch (error) {
        console.error('Error buscando productos similares:', error)
        visible.value = false
    }
}

watch(
    () => props.consulta,
    (nuevoValor, anteriorValor) => {
        if (nuevoValor && nuevoValor !== anteriorValor) {
            buscarSimilares(nuevoValor)
        } else if (!nuevoValor) {
            similares.value = []
            visible.value = false
        }
    }
)

const handleClickOutside = (event: MouseEvent) => {
    if (dropdownContainer.value && !dropdownContainer.value.contains(event.target as Node)) {
        visible.value = false
    }
}

onMounted(() => {
    document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside)
})
</script>