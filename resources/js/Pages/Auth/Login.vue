<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Login Karyawan" />

    <div class="min-h-screen bg-[#09090e] flex items-center justify-center relative overflow-hidden selection:bg-indigo-500 selection:text-white px-4">
        
        <div class="absolute top-0 -left-20 w-96 h-96 bg-purple-600 rounded-full mix-blend-screen filter blur-[120px] opacity-30 animate-pulse"></div>
        <div class="absolute bottom-0 -right-20 w-96 h-96 bg-indigo-600 rounded-full mix-blend-screen filter blur-[120px] opacity-20 animate-pulse" style="animation-delay: 2s;"></div>

        <Link href="/" class="absolute top-8 left-8 text-gray-400 hover:text-white flex items-center gap-2 transition-colors z-20 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda
        </Link>

        <div class="w-full max-w-md relative z-10">
            
            <div class="text-center mb-10">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-[0_0_30px_rgba(79,70,229,0.5)] mx-auto mb-5">
                    <span class="font-black text-white text-3xl">B</span>
                </div>
                <h1 class="text-3xl font-black text-white tracking-widest">BREVA<span class="text-indigo-500">.</span></h1>
                <p class="text-gray-400 mt-2 font-medium text-sm tracking-wide">Employee Access Portal</p>
            </div>

            <div class="bg-white/5 backdrop-blur-2xl border border-white/10 rounded-3xl p-8 shadow-[0_20px_50px_rgba(0,0,0,0.5)] relative overflow-hidden">
                
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-indigo-500 to-transparent opacity-50"></div>

                <div v-if="status" class="mb-4 font-medium text-sm text-green-400 text-center">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-indigo-300 uppercase tracking-wider mb-2">Email Address</label>
                        <input v-model="form.email" type="email" required autofocus autocomplete="username" 
                            class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3.5 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-gray-600" placeholder="admin@breva.com">
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-indigo-300 uppercase tracking-wider mb-2">Password</label>
                        <input v-model="form.password" type="password" required autocomplete="current-password" 
                            class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3.5 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-gray-600" placeholder="••••••••">
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer">
                            <Checkbox name="remember" v-model:checked="form.remember" class="bg-[#151722] border-white/20 text-indigo-500 rounded focus:ring-indigo-500 focus:ring-offset-[#09090e]" />
                            <span class="ml-2 text-sm text-gray-400 font-medium">Ingat Saya</span>
                        </label>
                    </div>

                    <button type="submit" :class="{ 'opacity-50 cursor-not-allowed': form.processing }" :disabled="form.processing"
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-4 rounded-xl shadow-[0_0_20px_rgba(79,70,229,0.3)] hover:shadow-[0_0_40px_rgba(79,70,229,0.6)] transition-all transform hover:-translate-y-1">
                        Masuk ke Sistem
                    </button>
                </form>
            </div>
        </div>

    </div>
</template>