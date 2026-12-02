<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { onMounted, ref, computed } from 'vue';

const props = defineProps({
    canLogin: Boolean,
    branches: Array,
    menus: Object,
});

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
};

const isScrolled = ref(false);
onMounted(() => {
    window.addEventListener('scroll', () => {
        isScrolled.value = window.scrollY > 50;
    });
});

// Flash Message System
const flashSuccess = computed(() => usePage().props.flash?.success);

// Form Reservasi
const formReservation = useForm({
    branch_id: '',
    customer_name: '',
    phone: '',
    reservation_time: '',
    guest_count: 1,
    special_request: ''
});

const submitReservation = () => {
    formReservation.post(route('landing.reservations.store'), {
        preserveScroll: true,
        onSuccess: () => formReservation.reset(),
    });
};

// Form Feedback / Laporan
const formFeedback = useForm({
    branch_id: '',
    customer_name: '',
    rating: 5,
    message: ''
});

const submitFeedback = () => {
    formFeedback.post(route('landing.feedbacks.store'), {
        preserveScroll: true,
        onSuccess: () => formFeedback.reset(),
    });
};
</script>

<template>
    <Head title="Welcome to BREVA" />

    <div class="min-h-screen bg-[#09090e] text-gray-100 font-sans selection:bg-indigo-500 selection:text-white overflow-x-hidden relative scroll-smooth">
        
        <transition name="fade">
            <div v-if="flashSuccess" class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-green-500/90 backdrop-blur-md text-white px-6 py-3 rounded-full shadow-2xl font-bold flex items-center border border-green-400">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ flashSuccess }}
            </div>
        </transition>

        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9InJnYmEoMjU1LCAyNTUsIDI1NSwgMC4wNSkiLz48L3N2Zz4=')] z-0"></div>

        <nav :class="['fixed top-0 w-full z-50 py-4 px-6 md:px-12 transition-all duration-500', isScrolled ? 'bg-[#09090e]/80 backdrop-blur-xl border-b border-white/10 shadow-2xl py-3' : 'bg-transparent py-6']">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center gap-3 relative z-10">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-[0_0_20px_rgba(79,70,229,0.4)]">
                        <span class="font-black text-white text-2xl">B</span>
                    </div>
                    <h1 class="text-3xl font-black tracking-widest text-white">
                        BREVA<span class="text-indigo-500">.</span>
                    </h1>
                </div>
                
                <div v-if="canLogin" class="space-x-4 relative z-10 hidden md:block">
                    <a href="#booking" class="text-gray-300 hover:text-white font-semibold transition px-4">Booking</a>
                    <a href="#feedback" class="text-gray-300 hover:text-white font-semibold transition px-4">Feedback</a>
                    
                    <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="group relative inline-flex items-center justify-center px-6 py-2.5 font-bold text-white bg-white/10 backdrop-blur-md border border-white/20 rounded-xl overflow-hidden transition-all hover:scale-105 hover:bg-white/20 ml-4">
                        Dashboard
                    </Link>
                    <Link v-else :href="route('login')" class="group relative inline-flex items-center justify-center px-8 py-2.5 font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl overflow-hidden transition-all shadow-[0_0_20px_rgba(79,70,229,0.3)] hover:shadow-[0_0_40px_rgba(79,70,229,0.6)] hover:-translate-y-1 ml-4">
                        Login Karyawan
                    </Link>
                </div>
            </div>
        </nav>

        <div class="relative w-full min-h-screen flex items-center pt-20 pb-12 z-10">
            <div class="absolute top-1/4 -left-32 w-[500px] h-[500px] bg-purple-600 rounded-full mix-blend-screen filter blur-[120px] opacity-30"></div>
            <div class="absolute top-1/3 -right-32 w-[600px] h-[600px] bg-indigo-600 rounded-full mix-blend-screen filter blur-[120px] opacity-20"></div>

            <div class="max-w-7xl mx-auto px-6 md:px-12 w-full grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative z-20 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 mb-6 px-4 py-2 rounded-full border border-indigo-500/30 bg-indigo-500/10 backdrop-blur-md text-indigo-300 font-bold text-sm tracking-wide shadow-[0_0_20px_rgba(79,70,229,0.2)]">
                        <span class="relative flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span></span>
                        A New Standard of Coffee
                    </div>
                    <h2 class="text-6xl md:text-7xl lg:text-[5rem] font-black text-white mb-6 leading-[1.1] drop-shadow-xl">
                        Future of <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400">Coffee Tech.</span>
                    </h2>
                    <p class="text-lg md:text-xl text-gray-400 mb-10 font-medium max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Platform manajemen coffee shop modern. Menyajikan harmoni rasa kopi premium dengan ekosistem digital yang efisien dan elegan di setiap cabang.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#menu" class="px-8 py-4 bg-white text-indigo-900 font-extrabold text-lg rounded-xl shadow-[0_0_30px_rgba(255,255,255,0.2)] hover:shadow-[0_0_40px_rgba(255,255,255,0.4)] transition-all duration-300 transform hover:-translate-y-1">Lihat Menu</a>
                        <a href="#booking" class="px-8 py-4 bg-white/5 backdrop-blur-xl border border-white/10 rounded-xl text-white font-bold text-lg hover:bg-white/10 transition-all duration-300">Reservasi Tempat</a>
                    </div>
                </div>

                <div class="relative z-20 h-[500px] hidden lg:block perspective-1000">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 bg-white/10 backdrop-blur-2xl border border-white/20 rounded-3xl p-6 shadow-[0_20px_50px_rgba(0,0,0,0.5)] animate-float-slow z-20">
                        <div class="w-full h-40 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl mb-4 relative shadow-inner flex items-center justify-center text-6xl">☕</div>
                        <h3 class="text-xl font-bold text-white mb-1">Signature Latte</h3>
                        <p class="text-sm text-indigo-200 font-semibold mb-4">Rp 28.000</p>
                        <div class="w-full py-3 bg-indigo-500 rounded-xl text-center text-white font-bold text-sm">Order Now</div>
                    </div>
                    <div class="absolute top-10 right-0 w-48 bg-[#1e1e2d]/80 backdrop-blur-xl border border-white/10 rounded-2xl p-4 shadow-2xl animate-float-medium z-30">
                        <div class="flex items-center gap-3 mb-2"><div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center text-green-400">📈</div><span class="text-xs text-gray-400 font-bold uppercase">Daily Sales</span></div>
                        <h4 class="text-xl font-black text-white">+ 84%</h4>
                    </div>
                    <div class="absolute bottom-16 left-0 w-40 bg-white border border-white/20 rounded-2xl p-4 shadow-[0_10px_30px_rgba(0,0,0,0.3)] animate-float-fast z-30">
                        <span class="text-yellow-400 text-lg block mb-1">⭐⭐⭐⭐⭐</span>
                        <p class="text-xs text-gray-800 font-bold mb-1">4.9/5 Rating</p>
                    </div>
                    <div class="absolute top-0 right-10 w-20 h-20 bg-blue-500 rounded-full blur-[30px] opacity-60 animate-pulse"></div>
                    <div class="absolute bottom-0 left-20 w-32 h-32 bg-purple-500 rounded-full blur-[40px] opacity-50 animate-pulse" style="animation-delay: 1s;"></div>
                </div>
            </div>
        </div>

        <div id="menu" class="py-32 px-6 md:px-12 bg-white relative z-20 rounded-t-[3rem] shadow-[0_-20px_50px_rgba(0,0,0,0.5)]">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-20">
                    <h3 class="text-sm font-black text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 tracking-widest uppercase mb-3">Discover the Taste</h3>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900">Eksplorasi Menu Kami</h2>
                </div>
                <div v-for="(categoryMenus, categoryName) in menus" :key="categoryName" class="mb-24">
                    <div class="flex items-center mb-10">
                        <h3 class="text-3xl font-black text-gray-800 mr-6">{{ categoryName }}</h3>
                        <div class="h-px flex-1 bg-gradient-to-r from-gray-200 to-transparent"></div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                        <div v-for="menu in categoryMenus" :key="menu.id" class="group bg-white rounded-3xl p-5 shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(79,70,229,0.15)] border border-gray-100 transition-all duration-500 transform hover:-translate-y-3">
                            <div class="relative h-56 w-full rounded-2xl bg-gradient-to-br from-gray-100 to-gray-50 mb-5 overflow-hidden flex items-center justify-center">
                                <img v-if="menu.image" :src="`/storage/${menu.image}`" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" />
                                <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-md px-3 py-1 rounded-lg text-xs font-black text-indigo-700 shadow-sm border border-white">{{ categoryName }}</div>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-2 line-clamp-1">{{ menu.name }}</h4>
                            <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-100">
                                <p class="text-lg font-black text-gray-800">{{ formatRupiah(menu.price) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-32 px-6 md:px-12 bg-[#0a0b12] relative z-10 border-t border-white/5">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16">
                
                <div id="booking" class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-8 relative overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/20 rounded-full blur-[80px]"></div>
                    <div class="relative z-10">
                        <h3 class="text-3xl font-black text-white mb-2">Reservasi Tempat</h3>
                        <p class="text-gray-400 text-sm mb-8">Pastikan meja Anda tersedia. Booking sekarang untuk meeting atau nongkrong santai.</p>
                        
                        <form @submit.prevent="submitReservation" class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-indigo-300 uppercase tracking-wider mb-2">Pilih Cabang</label>
                                <select v-model="formReservation.branch_id" required class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="" disabled>-- Pilih Lokasi Cabang --</option>
                                    <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }} - {{ branch.address }}</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-indigo-300 uppercase tracking-wider mb-2">Nama Anda</label>
                                    <input v-model="formReservation.customer_name" required type="text" class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-indigo-500" placeholder="John Doe">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-indigo-300 uppercase tracking-wider mb-2">No. WhatsApp</label>
                                    <input v-model="formReservation.phone" required type="text" class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-indigo-500" placeholder="0812...">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-indigo-300 uppercase tracking-wider mb-2">Waktu Kedatangan</label>
                                    <input v-model="formReservation.reservation_time" required type="datetime-local" class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-indigo-300 uppercase tracking-wider mb-2">Jumlah Orang</label>
                                    <input v-model="formReservation.guest_count" required type="number" min="1" class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-indigo-500" placeholder="2">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-indigo-300 uppercase tracking-wider mb-2">Pesan Khusus (Opsional)</label>
                                <textarea v-model="formReservation.special_request" rows="2" class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-indigo-500" placeholder="Cth: Minta meja dekat jendela..."></textarea>
                            </div>
                            <button type="submit" :disabled="formReservation.processing" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-indigo-500/50 transition-all transform hover:-translate-y-1">
                                Kirim Permintaan Reservasi
                            </button>
                        </form>
                    </div>
                </div>

                <div id="feedback" class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-8 relative overflow-hidden shadow-2xl">
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-purple-500/20 rounded-full blur-[80px]"></div>
                    <div class="relative z-10">
                        <h3 class="text-3xl font-black text-white mb-2">Laporan & Pelayanan</h3>
                        <p class="text-gray-400 text-sm mb-8">Bantu kami meningkatkan kualitas. Berikan penilaian dan saran untuk pelayanan kami.</p>
                        
                        <form @submit.prevent="submitFeedback" class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-purple-300 uppercase tracking-wider mb-2">Cabang yang Dikunjungi</label>
                                <select v-model="formFeedback.branch_id" required class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-purple-500 focus:border-purple-500">
                                    <option value="" disabled>-- Pilih Lokasi Cabang --</option>
                                    <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-purple-300 uppercase tracking-wider mb-2">Nama Anda (Opsional / Anonim)</label>
                                <input v-model="formFeedback.customer_name" required type="text" class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-purple-500" placeholder="Nama Anda">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-purple-300 uppercase tracking-wider mb-2">Tingkat Kepuasan (Rating)</label>
                                <div class="flex items-center gap-4 bg-[#151722] border border-white/10 rounded-xl px-4 py-3">
                                    <input type="range" v-model="formFeedback.rating" min="1" max="5" class="w-full accent-purple-500">
                                    <span class="text-2xl">{{ '⭐'.repeat(formFeedback.rating) }}</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-purple-300 uppercase tracking-wider mb-2">Ulasan / Keluhan / Saran</label>
                                <textarea v-model="formFeedback.message" required rows="4" class="w-full bg-[#151722] border border-white/10 rounded-xl text-white px-4 py-3 focus:ring-purple-500" placeholder="Ceritakan pengalaman Anda di sini..."></textarea>
                            </div>
                            <button type="submit" :disabled="formFeedback.processing" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-purple-500/50 transition-all transform hover:-translate-y-1 mt-2">
                                Kirim Ulasan
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <footer class="bg-[#050508] py-10 text-center text-gray-600 text-sm border-t border-white/5">
            <p class="font-medium tracking-wide">&copy; 2026 BREVA Coffee Management System.</p>
        </footer>

    </div>
</template>

<style>
.fade-enter-active, .fade-leave-active { transition: opacity 0.5s ease, transform 0.5s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translate(-50%, -20px); }
@keyframes float-slow { 0%, 100% { transform: translate(-50%, -50%) translateY(0); } 50% { transform: translate(-50%, -50%) translateY(-20px); } }
@keyframes float-medium { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
@keyframes float-fast { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
.animate-float-slow { animation: float-slow 6s ease-in-out infinite; }
.animate-float-medium { animation: float-medium 4s ease-in-out infinite; }
.animate-float-fast { animation: float-fast 3s ease-in-out infinite; }
.perspective-1000 { perspective: 1000px; }
</style>