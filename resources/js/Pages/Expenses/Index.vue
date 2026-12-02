<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    expenses: Array,
    incomeToday: Number,
    expenseToday: Number,
    branch: Object
});

const isModalOpen = ref(false);

const form = useForm({
    description: '',
    amount: '',
    date: new Date().toISOString().split('T')[0], // Default hari ini
});

const openAddModal = () => {
    form.reset('description', 'amount');
    form.clearErrors();
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const saveExpense = () => {
    form.post(route('expenses.store'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
    });
};

const deleteExpense = (id) => {
    if (confirm('Yakin ingin membatalkan dan menghapus catatan pengeluaran ini?')) {
        router.delete(route('expenses.destroy', id));
    }
};

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
};

const formatDate = (dateString) => {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
};
</script>

<template>
    <Head title="Keuangan Cabang" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Keuangan Cabang - {{ branch.name }}</h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-lg p-6 text-white flex items-center justify-between">
                        <div>
                            <p class="text-green-100 font-semibold mb-1">Pemasukan Kasir (Hari Ini)</p>
                            <h3 class="text-3xl font-black">{{ formatRupiah(incomeToday) }}</h3>
                        </div>
                        <div class="bg-white/20 p-3 rounded-full">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-red-500 to-rose-600 rounded-xl shadow-lg p-6 text-white flex items-center justify-between">
                        <div>
                            <p class="text-red-100 font-semibold mb-1">Total Pengeluaran (Hari Ini)</p>
                            <h3 class="text-3xl font-black">{{ formatRupiah(expenseToday) }}</h3>
                        </div>
                        <div class="bg-white/20 p-3 rounded-full">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-indigo-900">Riwayat Pengeluaran Operasional</h3>
                        <button @click="openAddModal" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow transition-all text-sm">
                            + Catat Pengeluaran
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-indigo-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Keterangan Biaya</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Nominal (Rp)</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Diinput Oleh</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-indigo-700 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="expense in expenses" :key="expense.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">{{ formatDate(expense.date) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ expense.description }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-600">- {{ formatRupiah(expense.amount) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ expense.user?.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                        <button @click="deleteExpense(expense.id)" class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded-md">Batalkan</button>
                                    </td>
                                </tr>
                                <tr v-if="expenses.length === 0">
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 font-medium">Belum ada catatan pengeluaran.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <Modal :show="isModalOpen" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Catat Pengeluaran Baru</h2>

                <form @submit.prevent="saveExpense" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                        <input v-model="form.date" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <InputError :message="form.errors.date" class="mt-2" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keterangan / Rincian Biaya</label>
                        <input v-model="form.description" type="text" placeholder="Contoh: Beli es batu 5 pack" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <InputError :message="form.errors.description" class="mt-2" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nominal Keluar (Rp)</label>
                        <input v-model="form.amount" type="number" min="1" placeholder="Contoh: 50000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <InputError :message="form.errors.amount" class="mt-2" />
                    </div>

                    <div class="mt-6 flex justify-end space-x-3 pt-4 border-t">
                        <button type="button" @click="closeModal" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Batal</button>
                        <button type="submit" :disabled="form.processing" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg disabled:opacity-50">
                            Simpan Pengeluaran
                        </button>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>