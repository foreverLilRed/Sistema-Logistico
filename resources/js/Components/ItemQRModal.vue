<template>
    <div @mouseenter="showTooltip" @mouseleave="hideTooltip" class="inline-block">
        <span class="text-sm text-black underline cursor-pointer">Ver QR</span>

        <teleport to="body">
            <div v-if="visible" class="fixed bg-white border border-gray-300 rounded-md p-4 text-sm text-black w-56"
                :style="{ top: `${position.y}px`, left: `${position.x}px` }" @mouseenter="cancelHide"
                @mouseleave="hideTooltip">
                <div v-if="loading" class="flex justify-center items-center h-24">
                    <svg class="animate-spin h-6 w-6 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8v4l3.5-3.5L12 0v4a8 8 0 01-8 8z"></path>
                    </svg>
                </div>

                <div v-else class="flex justify-center items-center">
                    <div v-html="svg_valor"></div>
                </div>

                <div v-if="!loading && svg_valor" class="mt-2 text-center gap-2">
                    <p class="text-xs">{{ nombre }}</p>
                    <button @click="downloadSVG"
                        class="px-1 bg-blue-600 text-white rounded-sm hover:bg-blue-700 text-xs">
                        Descargar
                    </button>
                </div>

            </div>
        </teleport>
    </div>
</template>

<script setup>
import axios from 'axios'
import { ref } from 'vue'

const props = defineProps({
    nombre: {
        type: String,
        required: true
    },
    itemId: {
        type: Number,
        required: true
    }
})

const visible = ref(false)
const loading = ref(false)
const svg_valor = ref('')
const position = ref({ x: 0, y: 0 })

let timeoutId = null
let hideTimeout = null

const consultarQR = async () => {
    try {
        const response = await axios.get(`/items/qr/${props.itemId}`)
        svg_valor.value = response.data.qr
    } catch (error) {
        console.error('Error al consultar el QR:', error)
        svg_valor.value = '<p class="text-red-500">Error al cargar el QR</p>'
    } finally {
        loading.value = false
    }
}

const showTooltip = (event) => {
    const { clientX, clientY } = event

    const windowWidth = window.innerWidth
    const tooltipWidth = 220

    let adjustedX = clientX + 10
    if (clientX + tooltipWidth > windowWidth) {
        adjustedX = clientX - tooltipWidth - 10
    }

    position.value = { x: adjustedX, y: clientY + 10 }

    visible.value = true
    loading.value = true
    svg_valor.value = ''
    consultarQR()
}

const hideTooltip = () => {
    hideTimeout = setTimeout(() => {
        visible.value = false
        loading.value = false
        svg_valor.value = ''
        clearTimeout(timeoutId)
    }, 200)
}

const cancelHide = () => {
    clearTimeout(hideTimeout)
}

const downloadSVG = () => {
    if (!svg_valor.value) return

    const blob = new Blob([svg_valor.value], { type: 'image/svg+xml' })

    const link = document.createElement('a')
    link.href = URL.createObjectURL(blob)
    link.download = `itemID_${props.itemId}_qr.svg`

    link.click()
}
</script>
