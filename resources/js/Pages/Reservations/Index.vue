<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({ reservations: Array });

const updateStatus = (id, status) => {
    router.put(route('reservations-admin.update', id), { status: status }, { preserveScroll: true });
};

const deleteData = (id) => {
    if (confirm('Hapus data reservasi ini?')) router.delete(route('reservations-admin.destroy', id));
};

const formatDate = (dateString) => {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute:'2-digit' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
};
</script>

<template>
    <Head title="Manajemen Reservasi" />
    <AuthenticatedLayout>
        <template #header><h2 class="font-semibold text-xl text-gray-800">Manajemen Reservasi Meja</h2></template>
        <div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pelanggan & Kontak</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Waktu & Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Cabang</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="res in reservations" :key="res.id" class="hover:bg-gray-50">
                                <td class="px-4 py-4">
                                    <div class="font-bold text-gray-900">{{ res.customer_name }}</div>
                                    <div class="text-sm text-indigo-600">{{ res.phone }}</div>
                                    <div v-if="res.special_request" class="text-xs text-gray-500 italic mt-1 bg-yellow-50 p-1 rounded">"{{ res.special_request }}"</div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="text-sm font-semibold text-gray-800">{{ formatDate(res.reservation_time) }}</div>
                                    <div class="text-xs font-bold text-gray-500 mt-1">{{ res.guest_count }} Orang</div>
                                </td>
                                <td class="px-4 py-4 text-sm font-medium text-gray-700">{{ res.branch.name }}</td>
                                <td class="px-4 py-4 text-center">
                                    <span v-if="res.status === 'Pending'" class="px-2 py-1 text-xs font-bold bg-yellow-100 text-yellow-700 rounded-md">Pending</span>
                                    <span v-else-if="res.status === 'Approved'" class="px-2 py-1 text-xs font-bold bg-green-100 text-green-700 rounded-md">Disetujui</span>
                                    <span v-else class="px-2 py-1 text-xs font-bold bg-red-100 text-red-700 rounded-md">Ditolak</span>
                                </td>
                                <td class="px-4 py-4 text-center space-x-2">
                                    <button v-if="res.status === 'Pending'" @click="updateStatus(res.id, 'Approved')" class="text-white bg-green-500 hover:bg-green-600 px-3 py-1.5 rounded text-xs font-bold shadow-sm">Terima</button>
                                    <button v-if="res.status === 'Pending'" @click="updateStatus(res.id, 'Rejected')" class="text-white bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded text-xs font-bold shadow-sm">Tolak</button>
                                    <button @click="deleteData(res.id)" class="text-gray-400 hover:text-red-500 text-xs px-2 py-1">Hapus</button>
                                </td>
                            </tr>
                            <tr v-if="reservations.length === 0"><td colspan="5" class="text-center py-6 text-gray-400">Belum ada reservasi.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div></div>
    </AuthenticatedLayout>
</template>