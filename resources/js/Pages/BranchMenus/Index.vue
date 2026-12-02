<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({
    menus: Array,
    branchName: String,
});

const toggleAvailability = (menuId, currentStatus) => {
    router.post(route('branch-menus.toggle'), {
        menu_id: menuId,
        is_available: !currentStatus // Balikkan status
    }, {
        preserveScroll: true
    });
};

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
};
</script>

<template>
    <Head title="Ketersediaan Menu" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Operasional: Ketersediaan Menu</h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-indigo-900">Atur Ketersediaan di Cabang</h3>
                            <p class="text-sm text-gray-600 mt-1">Lokasi Anda: <span class="font-bold text-blue-600">{{ branchName }}</span></p>
                        </div>
                    </div>

                    <div class="p-6">
                        <div v-if="menus.length === 0" class="text-center py-8 text-gray-500">
                            Belum ada menu master dari pusat.
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div v-for="menu in menus" :key="menu.id" 
                                 class="border rounded-xl p-4 flex flex-col items-center text-center transition-all shadow-sm"
                                 :class="menu.is_available ? 'bg-white border-gray-200' : 'bg-red-50 border-red-200 opacity-80'">
                                
                                <img v-if="menu.image" :src="`/storage/${menu.image}`" class="w-24 h-24 object-cover rounded-full shadow-md mb-4" />
                                <div v-else class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 mb-4 shadow-md">No Img</div>
                                
                                <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full mb-2 bg-indigo-100 text-indigo-700">{{ menu.category }}</span>
                                <h4 class="text-lg font-bold text-gray-900">{{ menu.name }}</h4>
                                <p class="text-sm text-gray-500 font-semibold mb-4">{{ formatRupiah(menu.price) }}</p>

                                <button @click="toggleAvailability(menu.id, menu.is_available)" 
                                        class="mt-auto w-full py-2 rounded-lg font-bold text-white transition-all shadow-sm"
                                        :class="menu.is_available ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600'">
                                    {{ menu.is_available ? '✔️ Tersedia' : '❌ Sold Out' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>