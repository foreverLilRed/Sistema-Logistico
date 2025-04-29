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
import { Notification, NotificationProgress, Notivue } from 'notivue';
import Alert from '../Components/Alert.vue';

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
                    <img src="/images/LOGO_AVITARE.png" class="w-[40px]" alt="">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2">
                            <div>
                                <p class="text-sm font-medium">Pedro Rojas Maldonado</p>
                                <p class="text-xs text-muted-foreground">Ingeniero de Sistemas</p>
                            </div>
                            <button @click="logout" class="text-white hover:bg-red-600 cursor-pointer text-xs gap-1 bg-red-500 rounded-md p-1 font-semibold flex items-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Interface / Exit"> <path id="Vector" d="M12 15L15 12M15 12L12 9M15 12H4M4 7.24802V7.2002C4 6.08009 4 5.51962 4.21799 5.0918C4.40973 4.71547 4.71547 4.40973 5.0918 4.21799C5.51962 4 6.08009 4 7.2002 4H16.8002C17.9203 4 18.4796 4 18.9074 4.21799C19.2837 4.40973 19.5905 4.71547 19.7822 5.0918C20 5.5192 20 6.07899 20 7.19691V16.8036C20 17.9215 20 18.4805 19.7822 18.9079C19.5905 19.2842 19.2837 19.5905 18.9074 19.7822C18.48 20 17.921 20 16.8031 20H7.19691C6.07899 20 5.5192 20 5.0918 19.7822C4.71547 19.5905 4.40973 19.2839 4.21799 18.9076C4 18.4798 4 17.9201 4 16.8V16.75" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                                Cerrar sesión</button>
                        </div>
                    </div>
                </header>
                <main class="p-6">
                    <Notivue v-slot="item">
                        <Notification :item="item" >
                            <NotificationProgress :item="item" />
                        </Notification>
                    </Notivue>
                    <slot/>
                </main>
            </div>
        </div>
    </div>
</template>