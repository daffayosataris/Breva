<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({ feedbacks: Array });

const deleteData = (id) => {
    if (confirm('Hapus laporan/ulasan ini?')) router.delete(route('feedbacks-admin.destroy', id));
};
</script>

<template>
    <Head title="Laporan & Ulasan" />
    <AuthenticatedLayout>
        <template #header><h2 class="font-semibold text-xl text-gray-800">Laporan & Ulasan Pelanggan</h2></template>
        <div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="fb in feedbacks" :key="fb.id" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative">
                    <button @click="deleteData(fb.id)" class="absolute top-4 right-4 text-gray-300 hover:text-red-500 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold">
                            {{ fb.customer_name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">{{ fb.customer_name }}</h4>
                            <p class="text-xs text-gray-500">Cabang: <span class="text-indigo-600 font-semibold">{{ fb.branch.name }}</span></p>
                        </div>
                    </div>
                    <div class="text-yellow-400 text-lg mb-3 tracking-widest">{{ '⭐'.repeat(fb.rating) }}</div>
                    <div class="bg-gray-50 p-4 rounded-xl text-sm text-gray-700 italic border border-gray-100 leading-relaxed">
                        "{{ fb.message }}"
                    </div>
                    <p class="text-[10px] text-gray-400 mt-4 text-right">{{ new Date(fb.created_at).toLocaleDateString('id-ID') }}</p>
                </div>
            </div>
            <div v-if="feedbacks.length === 0" class="text-center py-20 text-gray-400 font-medium">Belum ada ulasan dari pelanggan.</div>
        </div></div>
    </AuthenticatedLayout>
</template>