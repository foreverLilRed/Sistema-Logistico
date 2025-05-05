<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticationCardLogo from '@/Components/AuthenticationCardLogo.vue';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.transform(data => ({
        ...data,
        remember: form.remember ? 'on' : '',
    })).post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>

    <Head title="Log in" />

    <div class="min-h-screen flex flex-col md:flex-row">
        <div class="hidden md:flex w-full md:w-1/2 bg-green-500 items-center justify-center p-8">
            <div class="text-center">
                <AuthenticationCardLogo class="mx-auto" />
            </div>
        </div>


        <!-- Right side (Login Form) -->
        <div class="flex w-full md:w-1/2 items-center justify-center p-8">
            <div class="w-full max-w-md">
                <!-- Logo visible solo en móvil -->
                <div class="flex md:hidden justify-center mb-8">
                    <AuthenticationCardLogo class="w-24 h-24" />
                </div>

                <div v-if="status" class="mb-4 font-medium text-sm text-green-600 text-center">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <InputLabel for="email" value="Correo" />
                        <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full" required
                            autofocus autocomplete="username" />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div>
                        <InputLabel for="password" value="Contraseña" />
                        <TextInput id="password" v-model="form.password" type="password" class="mt-1 block w-full"
                            required autocomplete="current-password" />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div>
                        <PrimaryButton class="w-full justify-center" :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing">
                            Ingresar
                        </PrimaryButton>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</template>
