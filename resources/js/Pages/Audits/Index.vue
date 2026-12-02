<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({ audits: Array });

const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute:'2-digit', second:'2-digit' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
};

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
};
</script>

<template>
    <Head title="Audit Log Sistem" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-100 text-red-600 rounded-full flex items-center justify-center font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h2 class="font-bold text-xl text-gray-800">Security Audit Log (CCTV Sistem)</h2>
            </div>
        </template>
        
        <div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-red-100">
                <div class="p-6 border-b border-gray-100 bg-red-50/30">
                    <p class="text-sm text-gray-600">Semua aktivitas penambahan, perubahan, dan penghapusan data penting tercatat di sini secara permanen.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Waktu & User</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Aktivitas</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Data Lama (Before)</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Data Baru (After)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="audit in audits" :key="audit.id" class="hover:bg-red-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-red-600">{{ formatDate(audit.created_at) }}</div>
                                    <div class="text-xs font-semibold text-gray-900 mt-1">{{ audit.user ? audit.user.name : 'System/Unknown' }}</div>
                                    <div class="text-[10px] text-gray-400">IP: {{ audit.ip_address }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span v-if="audit.event === 'created'" class="px-2 py-1 text-xs font-bold bg-green-100 text-green-700 rounded-md uppercase">Insert Data</span>
                                    <span v-else-if="audit.event === 'updated'" class="px-2 py-1 text-xs font-bold bg-blue-100 text-blue-700 rounded-md uppercase">Update Data</span>
                                    <span v-else-if="audit.event === 'deleted'" class="px-2 py-1 text-xs font-bold bg-red-100 text-red-700 rounded-md uppercase">Delete Data</span>
                                    <div class="text-xs font-bold text-gray-500 mt-2">Target: {{ audit.model_name }} (ID: {{ audit.auditable_id }})</div>
                                </td>
                                <td class="px-6 py-4 text-xs font-medium text-gray-500">
                                    <pre v-if="Object.keys(audit.old_values).length" class="bg-gray-100 p-2 rounded-lg max-w-xs overflow-x-auto whitespace-pre-wrap">{{ JSON.stringify(audit.old_values, null, 2) }}</pre>
                                    <span v-else class="italic text-gray-300">-</span>
                                </td>
                                <td class="px-6 py-4 text-xs font-medium text-gray-800">
                                    <pre v-if="Object.keys(audit.new_values).length" class="bg-blue-50 text-blue-800 p-2 rounded-lg max-w-xs overflow-x-auto whitespace-pre-wrap border border-blue-100">{{ JSON.stringify(audit.new_values, null, 2) }}</pre>
                                    <span v-else class="italic text-gray-300">-</span>
                                </td>
                            </tr>
                            <tr v-if="audits.length === 0"><td colspan="4" class="text-center py-10 text-gray-400 font-medium">Belum ada aktivitas terekam.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div></div>
    </AuthenticatedLayout>
</template>