<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Sidebar from '@/Components/Sidebar.vue';

import Card from '@/Components/Card.vue';
import CardHeader from '@/Components/CardHeader.vue';
import CardTitle from '@/Components/CardTitle.vue';
import CardContent from '@/Components/CardContent.vue';
import CardDescription from '@/Components/CardDescription.vue';
import Dashboard from '@/Components/Dashboard.vue';
import FlashMessages from '@/Components/FlashMessages.vue';

const darkMode = ref(false);

const logout = () => {
    router.post(route('logout'));
};
</script>

<template>
    <div :class="darkMode ? 'dark' : ''">
        <div class="flex h-screen bg-background">
            <Sidebar />
            <div class="flex-1 overflow-auto">
                <header class="sticky top-0 z-10 flex h-16 items-center justify-between border-b bg-background px-6">
                    <h1 class="text-xl font-semibold">Logística</h1>
                    <div class="flex items-center gap-4">
                        <!--
                        <button @click="darkMode = !darkMode" class="p-2 border rounded">
                            {{ darkMode ? '☀️' : '🌙' }}
                        </button>
                        -->
                        <div class="flex items-center gap-2">
                            <div class="relative h-8 w-8 overflow-hidden rounded-full bg-primary/10">
                                <img src="/placeholder.svg?height=32&width=32" alt="Avatar del usuario"
                                    class="h-full w-full object-cover" />
                            </div>
                            <div>
                                <p class="text-sm font-medium">Pedro Rojas Maldonado</p>
                                <p class="text-xs text-muted-foreground">Ingeniero de Sistemas</p>
                            </div>
                            <button @click="logout" class="text-red-500 text-sm">Cerrar sesión</button>
                        </div>
                    </div>
                </header>
                <main class="p-6">
                    <FlashMessages/>
                    <slot/>
                </main>
            </div>
        </div>
    </div>
</template>