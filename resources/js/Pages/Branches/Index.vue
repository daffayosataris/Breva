<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    branches: Array,
});

// State untuk Modal
const isModalOpen = ref(false);
const isEditing = ref(false);
const currentBranchId = ref(null);

// Form menggunakan bawaan Inertia
const form = useForm({
    name: '',
    address: '',
    phone: '',
    is_active: true,
});

// Fungsi buka modal untuk Tambah
const openAddModal = () => {
    isEditing.value = false;
    form.reset();
    form.clearErrors();
    isModalOpen.value = true;
};

// Fungsi buka modal untuk Edit
const openEditModal = (branch) => {
    isEditing.value = true;
    currentBranchId.value = branch.id;
    form.name = branch.name;
    form.address = branch.address;
    form.phone = branch.phone;
    form.is_active = branch.is_active ? true : false;
    form.clearErrors();
    isModalOpen.value = true;
};

// Fungsi tutup modal
const closeModal = () => {
    isModalOpen.value = false;
    setTimeout(() => form.reset(), 200);
};

// Fungsi Simpan (Create / Update)
const saveBranch = () => {
    if (isEditing.value) {
        form.put(route('branches.update', currentBranchId.value), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('branches.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

// Fungsi Hapus
const deleteBranch = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus cabang ini?')) {
        form.delete(route('branches.destroy', id));
    }
};
</script>

<template>
    <Head title="Manajemen Cabang" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Cabang BREVA</h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                        <h3 class="text-lg font-bold text-indigo-900">Daftar Cabang</h3>
                        <button @click="openAddModal" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow transition-all text-sm">
                            + Tambah Cabang
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-indigo-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Nama Cabang</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Alamat</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Telepon</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-indigo-700 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="branch in branches" :key="branch.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ branch.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ branch.address }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ branch.phone }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span v-if="branch.is_active" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                        <span v-else class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tutup</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center space-x-3">
                                        <button @click="openEditModal(branch)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                        <button @click="deleteBranch(branch.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                                <tr v-if="branches.length === 0">
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada data cabang.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <Modal :show="isModalOpen" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">
                    {{ isEditing ? 'Edit Cabang' : 'Tambah Cabang Baru' }}
                </h2>

                <form @submit.prevent="saveBranch" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Cabang</label>
                        <input v-model="form.name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Cth: BREVA Senopati">
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alamat</label>
                        <textarea v-model="form.address" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        <InputError :message="form.errors.address" class="mt-2" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                        <input v-model="form.phone" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <InputError :message="form.errors.phone" class="mt-2" />
                    </div>

                    <div class="flex items-center">
                        <input v-model="form.is_active" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Cabang Aktif / Beroperasi</label>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" @click="closeModal" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Batal</button>
                        <button type="submit" :disabled="form.processing" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg disabled:opacity-50">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>