<template>
    <div class="relative" ref="dropdown">
        <button @click="toggleDropdown"
            class="text-white bg-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center"
            type="button">
            {{ selectedCategory ? selectedCategory.nombre : 'Seleccionar categoría' }}
            <svg class="w-2.5 h-2.5 ml-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 10 6">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 1 4 4 4-4" />
            </svg>
        </button>

        <div v-if="isOpen" class="absolute z-10 bg-white rounded-lg shadow-md w-full mt-2 dark:bg-gray-700">
            <div class="p-3">
                <input type="text" v-model="search" @input="fetchCategories"
                    class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Buscar categoría..." />
            </div>

            <ul v-if="categories.length" class="max-h-48 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                <li v-for="category in categories" :key="category.id" @click="selectCategory(category)"
                    class="cursor-pointer px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                    {{ category.nombre }}
                </li>
            </ul>

            <p v-else class="text-center text-gray-500 py-2">No se encontraron categorías</p>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            isOpen: false,
            search: '',
            categories: [],
            selectedCategory: null
        };
    },
    mounted() {
        this.fetchCategories();
        document.addEventListener("click", this.handleClickOutside);
    },
    beforeUnmount() {
        document.removeEventListener("click", this.handleClickOutside);
    },
    methods: {
        toggleDropdown() {
            this.isOpen = !this.isOpen;
        },
        async fetchCategories() {
            try {
                const response = await axios.get('/categorias/search', {
                    params: { search: this.search || '' } 
                });

                this.categories = response.data.data;

            } catch (error) {
                console.error('Error al obtener categorías:', error);
            }
        },
        selectCategory(category) {
            this.selectedCategory = category;
            this.isOpen = false; 
            this.$emit('categoria-seleccionada', category.id);
        },
        handleClickOutside(event) {
            if (this.$refs.dropdown && !this.$refs.dropdown.contains(event.target)) {
                this.isOpen = false;
            }
        }
    }
};
</script>
