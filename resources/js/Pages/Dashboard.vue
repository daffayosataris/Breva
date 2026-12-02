<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js';
import { Bar } from 'vue-chartjs';

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend);

const props = defineProps({
    stats: Object,
    chart: Object,
    recentTransactions: Array,
});

const user = usePage().props.auth.user;
const roles = usePage().props.auth.roles;
const branch = usePage().props.auth.branch;

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
};

// Konfigurasi Grafik Batang
const chartData = {
  labels: props.chart.labels,
  datasets: [
    {
      label: 'Pendapatan (Rp)',
      backgroundColor: 'rgba(79, 70, 229, 0.8)', // Indigo color
      hoverBackgroundColor: 'rgba(99, 102, 241, 1)',
      borderRadius: 6,
      data: props.chart.data
    }
  ]
};

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { display: false } },
  scales: {
      y: { beginAtZero: true, grid: { borderDash: [2, 4], color: '#f3f4f6' }, border: { display: false } },
      x: { grid: { display: false }, border: { display: false } }
  }
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 tracking-tight">Overview Dashboard</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Selamat datang, <span class="font-bold text-indigo-600">{{ user.name }}</span>! 
                        Anda login sebagai <span class="font-bold text-purple-600">{{ roles[0] }}</span> 
                        <span v-if="branch">di cabang <span class="font-bold text-blue-600">{{ branch.name }}</span></span>.
                    </p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute right-0 top-0 w-24 h-24 bg-indigo-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                        <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center font-bold text-xl mr-4 relative z-10">💰</div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Omset</p>
                            <h3 class="text-2xl font-black text-gray-900">{{ formatRupiah(stats.totalIncome) }}</h3>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center font-bold text-xl mr-4 relative z-10">🛒</div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Transaksi</p>
                            <h3 class="text-2xl font-black text-gray-900">{{ stats.totalTransactions }} <span class="text-sm font-medium text-gray-500">Struk</span></h3>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute right-0 top-0 w-24 h-24 bg-purple-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                        <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center font-bold text-xl mr-4 relative z-10">🏪</div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Cabang Aktif</p>
                            <h3 class="text-2xl font-black text-gray-900">{{ stats.activeBranches }} <span class="text-sm font-medium text-gray-500">Lokasi</span></h3>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute right-0 top-0 w-24 h-24 bg-green-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                        <div class="w-14 h-14 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center font-bold text-xl mr-4 relative z-10">👥</div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Karyawan</p>
                            <h3 class="text-2xl font-black text-gray-900">{{ stats.totalEmployees }} <span class="text-sm font-medium text-gray-500">Orang</span></h3>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">Tren Pendapatan 7 Hari Terakhir</h3>
                        <div class="h-[300px] w-full">
                            <Bar :data="chartData" :options="chartOptions" />
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-800">Transaksi Terbaru</h3>
                            <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-md">Live</span>
                        </div>
                        
                        <div class="flex-1 overflow-y-auto space-y-4">
                            <div v-for="trx in recentTransactions" :key="trx.id" class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-xl transition-colors border border-transparent hover:border-gray-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-blue-50 rounded-full flex items-center justify-center text-indigo-600 font-bold shadow-inner">
                                        {{ trx.branch.name.charAt(6) || 'B' }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">{{ trx.invoice_no }}</p>
                                        <p class="text-[10px] text-gray-500">{{ new Date(trx.created_at).toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'}) }} • Kasir: {{ trx.cashier.name.split(' ')[0] }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-black text-indigo-600">{{ formatRupiah(trx.total_amount) }}</p>
                                    <p class="text-[10px] font-bold text-gray-400">{{ trx.payment_method }}</p>
                                </div>
                            </div>

                            <div v-if="recentTransactions.length === 0" class="text-center py-10 text-gray-400">
                                Belum ada transaksi tercatat.
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>