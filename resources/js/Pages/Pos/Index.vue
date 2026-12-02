<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    menus: Array,
    branch: Object,
});

const flash = computed(() => usePage().props.flash);
const errors = computed(() => usePage().props.errors);

// State untuk Keranjang & Checkout
const cart = ref([]);
const isCheckoutModalOpen = ref(false);
const payAmount = ref('');
const paymentMethod = ref('Cash');

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
};

// Fungsi Keranjang
const addToCart = (menu) => {
    const existingItem = cart.value.find(item => item.id === menu.id);
    if (existingItem) {
        existingItem.qty++;
    } else {
        cart.value.push({
            id: menu.id,
            name: menu.name,
            price: menu.price,
            qty: 1
        });
    }
};

const increaseQty = (item) => item.qty++;
const decreaseQty = (item) => {
    if (item.qty > 1) {
        item.qty--;
    } else {
        cart.value = cart.value.filter(i => i.id !== item.id);
    }
};

const totalPesan = computed(() => {
    return cart.value.reduce((total, item) => total + (item.price * item.qty), 0);
});

const returnAmount = computed(() => {
    const pay = parseInt(payAmount.value) || 0;
    return pay >= totalPesan.value ? pay - totalPesan.value : 0;
});

// Proses Checkout
const openCheckoutModal = () => {
    if (cart.value.length === 0) return alert('Keranjang masih kosong!');
    payAmount.value = totalPesan.value; // Set default uang pas
    isCheckoutModalOpen.value = true;
};

const processCheckout = () => {
    if (parseInt(payAmount.value) < totalPesan.value) {
        return alert('Uang bayar tidak mencukupi!');
    }

    router.post(route('pos.checkout'), {
        cart: cart.value,
        pay_amount: payAmount.value,
        payment_method: paymentMethod.value
    }, {
        onSuccess: () => {
            cart.value = []; // Kosongkan keranjang
            isCheckoutModalOpen.value = false;
            alert('Transaksi Berhasil Tersimpan!');
        }
    });
};
</script>

<template>
    <Head title="Point of Sale (POS)" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">POS Kasir - {{ branch.name }}</h2>
        </template>

        <div class="py-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="flex flex-col lg:flex-row gap-6">
                    
                    <div class="w-full lg:w-2/3 bg-white p-6 rounded-lg shadow-sm">
                        <h3 class="font-bold text-lg text-indigo-900 mb-4">Pilih Menu</h3>
                        
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 h-[600px] overflow-y-auto custom-scrollbar pr-2">
                            <div v-for="menu in menus" :key="menu.id" 
                                 @click="addToCart(menu)"
                                 class="border rounded-xl p-4 cursor-pointer hover:shadow-lg hover:border-indigo-500 transition-all flex flex-col items-center text-center bg-gray-50 active:scale-95">
                                <img v-if="menu.image" :src="`/storage/${menu.image}`" class="w-20 h-20 object-cover rounded-full shadow-sm mb-3" />
                                <div v-else class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 mb-3 text-xs shadow-sm">No Img</div>
                                
                                <h4 class="text-sm font-bold text-gray-800 line-clamp-2 leading-tight">{{ menu.name }}</h4>
                                <p class="text-xs text-indigo-600 font-bold mt-2">{{ formatRupiah(menu.price) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-full lg:w-1/3 bg-white rounded-lg shadow-sm flex flex-col h-[680px]">
                        <div class="p-4 border-b bg-indigo-50 rounded-t-lg">
                            <h3 class="font-bold text-lg text-indigo-900">Pesanan Saat Ini</h3>
                        </div>

                        <div class="flex-1 p-4 overflow-y-auto custom-scrollbar">
                            <div v-if="cart.length === 0" class="text-center text-gray-400 py-10 flex flex-col items-center">
                                <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                Keranjang kosong.<br>Klik menu untuk menambah.
                            </div>

                            <div v-for="item in cart" :key="item.id" class="flex justify-between items-center mb-4 p-3 bg-gray-50 rounded-lg border">
                                <div class="flex-1">
                                    <h4 class="text-sm font-bold text-gray-800">{{ item.name }}</h4>
                                    <p class="text-xs text-gray-500">{{ formatRupiah(item.price) }}</p>
                                </div>
                                <div class="flex items-center space-x-3 ml-2">
                                    <button @click="decreaseQty(item)" class="w-7 h-7 bg-red-100 text-red-600 rounded-full font-bold hover:bg-red-200">-</button>
                                    <span class="font-bold text-sm w-4 text-center">{{ item.qty }}</span>
                                    <button @click="increaseQty(item)" class="w-7 h-7 bg-green-100 text-green-600 rounded-full font-bold hover:bg-green-200">+</button>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 border-t bg-gray-50 rounded-b-lg">
                            <div class="flex justify-between items-center mb-4">
                                <span class="font-bold text-gray-600">Total Tagihan:</span>
                                <span class="text-2xl font-extrabold text-indigo-700">{{ formatRupiah(totalPesan) }}</span>
                            </div>
                            <button @click="openCheckoutModal" :disabled="cart.length === 0" class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-400 text-white font-bold py-4 rounded-xl shadow-lg transition-all text-lg flex justify-center items-center">
                                Proses Pembayaran
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <Modal :show="isCheckoutModalOpen" @close="isCheckoutModalOpen = false">
            <div class="p-6">
                <h2 class="text-2xl font-black text-gray-900 mb-6 border-b pb-3">Konfirmasi Pembayaran</h2>
                
                <div class="space-y-5">
                    <div class="bg-indigo-50 p-4 rounded-lg flex justify-between items-center border border-indigo-100">
                        <span class="font-semibold text-indigo-900 text-lg">Total Tagihan</span>
                        <span class="text-2xl font-black text-indigo-700">{{ formatRupiah(totalPesan) }}</span>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Metode Pembayaran</label>
                        <select v-model="paymentMethod" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-semibold text-lg py-3">
                            <option value="Cash">Tunai (Cash)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                    </div>

                    <div v-if="paymentMethod === 'Cash'">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nominal Uang Diterima (Rp)</label>
                        <input v-model="payAmount" type="number" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-2xl font-bold py-3 text-right text-green-700" placeholder="0">
                        
                        <div class="flex gap-2 mt-2">
                            <button @click="payAmount = totalPesan" class="flex-1 bg-gray-100 hover:bg-gray-200 py-2 rounded text-sm font-bold border">Uang Pas</button>
                            <button @click="payAmount = 50000" class="flex-1 bg-gray-100 hover:bg-gray-200 py-2 rounded text-sm font-bold border">50k</button>
                            <button @click="payAmount = 100000" class="flex-1 bg-gray-100 hover:bg-gray-200 py-2 rounded text-sm font-bold border">100k</button>
                        </div>
                    </div>

                    <div v-if="paymentMethod === 'Cash'" class="bg-gray-100 p-4 rounded-lg flex justify-between items-center border border-gray-200 mt-2">
                        <span class="font-semibold text-gray-700">Kembalian</span>
                        <span class="text-xl font-bold" :class="returnAmount < 0 ? 'text-red-500' : 'text-green-600'">
                            {{ formatRupiah(returnAmount) }}
                        </span>
                    </div>

                    <div class="mt-8 flex justify-end gap-3 pt-4 border-t">
                        <button @click="isCheckoutModalOpen = false" class="px-6 py-3 bg-white text-gray-700 border font-bold rounded-lg hover:bg-gray-50 transition">Batal</button>
                        <button @click="processCheckout" class="px-8 py-3 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 shadow-lg transition transform hover:-translate-y-0.5">Selesaikan Pembayaran</button>
                    </div>
                </div>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>