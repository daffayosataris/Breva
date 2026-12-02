<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    menus: Array,
});

const isModalOpen = ref(false);
const isEditing = ref(false);
const currentMenuId = ref(null);
const fileInput = ref(null);

// Kita gunakan router.post untuk mengedit dengan file (Workaround bawaan Inertia)
const form = useForm({
    name: '',
    category: 'Coffee',
    price: '',
    image: null,
    is_active: true,
    _method: 'POST', // Default POST
});

const openAddModal = () => {
    isEditing.value = false;
    form.reset();
    form.clearErrors();
    form._method = 'POST';
    if(fileInput.value) fileInput.value.value = null;
    isModalOpen.value = true;
};

const openEditModal = (menu) => {
    isEditing.value = true;
    currentMenuId.value = menu.id;
    form.name = menu.name;
    form.category = menu.category;
    form.price = menu.price;
    form.image = null; // Kosongkan file input saat edit
    form.is_active = menu.is_active ? true : false;
    form._method = 'PUT'; // Ubah method jadi PUT untuk update via form-data
    form.clearErrors();
    if(fileInput.value) fileInput.value.value = null;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    setTimeout(() => form.reset(), 200);
};

const handleImageUpload = (e) => {
    form.image = e.target.files[0];
};

const saveMenu = () => {
    if (isEditing.value) {
        // Update menggunakan form-data agar gambar bisa terkirim
        form.post(route('menus.update', currentMenuId.value), {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('menus.store'), {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    }
};

const deleteMenu = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
        router.delete(route('menus.destroy', id));
    }
};

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
};
</script>

<template>
    <Head title="Manajemen Menu Global" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Menu Global</h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                        <h3 class="text-lg font-bold text-indigo-900">Daftar Master Menu</h3>
                        <button @click="openAddModal" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow transition-all text-sm">
                            + Tambah Menu Baru
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-indigo-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Foto</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Nama Menu</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Harga Dasar</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-indigo-700 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="menu in menus" :key="menu.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <img v-if="menu.image" :src="`/storage/${menu.image}`" class="h-12 w-12 object-cover rounded-md shadow-sm border border-gray-200" alt="Menu image" />
                                        <div v-else class="h-12 w-12 rounded-md bg-gray-100 flex items-center justify-center text-gray-400 text-xs border border-gray-200">No Img</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ menu.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-md bg-blue-100 text-blue-800">{{ menu.category }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ formatRupiah(menu.price) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span v-if="menu.is_active" class="text-green-600 font-bold">Aktif</span>
                                        <span v-else class="text-red-600 font-bold">Nonaktif</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center space-x-3">
                                        <button @click="openEditModal(menu)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                        <button @click="deleteMenu(menu.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                                <tr v-if="menus.length === 0">
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 font-medium">Belum ada data menu.</td>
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
                    {{ isEditing ? 'Edit Menu' : 'Tambah Menu Baru' }}
                </h2>

                <form @submit.prevent="saveMenu" class="space-y-4" enctype="multipart/form-data">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Menu</label>
                        <input v-model="form.name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <select v-model="form.category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="Coffee">Coffee</option>
                                <option value="Non-Coffee">Non-Coffee</option>
                                <option value="Food">Food / Pastry</option>
                                <option value="Snack">Snack</option>
                            </select>
                            <InputError :message="form.errors.category" class="mt-2" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                            <input v-model="form.price" type="number" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <InputError :message="form.errors.price" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto Menu <span v-if="isEditing" class="text-xs text-gray-400">(Opsional jika tidak diganti)</span></label>
                        <input type="file" ref="fileInput" @change="handleImageUpload" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <InputError :message="form.errors.image" class="mt-2" />
                    </div>

                    <div class="flex items-center mt-2">
                        <input v-model="form.is_active" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-900">Menu Tersedia</label>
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