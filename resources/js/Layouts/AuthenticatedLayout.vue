<script setup>
import { ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();
const user = page.props.auth.user;
const roles = page.props.auth.roles;
const hasRole = (roleName) => roles.includes(roleName);
</script>

<template>
    <div class="flex h-screen bg-gray-50 font-sans">
        
        <aside class="w-64 bg-[#09090e] text-white flex flex-col shadow-2xl transition-all duration-300 border-r border-white/5">
            <div class="h-20 flex items-center justify-center border-b border-white/10 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-purple-500/10"></div>
                <h1 class="text-3xl font-extrabold tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400 relative z-10">BREVA</h1>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto custom-scrollbar">
                
                <Link :href="route('dashboard')" class="flex items-center px-4 py-3 rounded-xl transition-colors" :class="route().current('dashboard') ? 'bg-indigo-600 text-white font-bold shadow-lg shadow-indigo-500/30' : 'text-gray-400 hover:bg-white/5 hover:text-white'">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </Link>

                <template v-if="hasRole('Super Admin') || hasRole('CEO')">
                    <div class="pt-4 pb-2"><p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Master Data</p></div>
                    <Link :href="route('branches.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('branches.*') ? 'bg-indigo-600 text-white font-bold' : 'text-gray-400 hover:bg-white/5 hover:text-white'">Manajemen Cabang</Link>
                    <Link :href="route('users.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('users.*') ? 'bg-indigo-600 text-white font-bold' : 'text-gray-400 hover:bg-white/5 hover:text-white'">Manajemen User</Link>
                    <Link :href="route('menus.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('menus.*') ? 'bg-indigo-600 text-white font-bold' : 'text-gray-400 hover:bg-white/5 hover:text-white'">Manajemen Menu Global</Link>
                    
                    <div class="pt-4 pb-2"><p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Monitoring</p></div>
                    <Link :href="route('reports.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('reports.*') ? 'bg-indigo-600 text-white font-bold' : 'text-gray-400 hover:bg-white/5 hover:text-white'">Laporan Global</Link>
                    
                    <Link :href="route('audits.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('audits.*') ? 'bg-red-600 text-white font-bold shadow-lg shadow-red-500/30' : 'text-red-400 hover:bg-red-500/10 hover:text-red-300'">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Audit Log (CCTV)
                    </Link>
                </template>

                <template v-if="hasRole('Admin Cabang')">
                    <div class="pt-4 pb-2"><p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Operasional Cabang</p></div>
                    <Link :href="route('branch-menus.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('branch-menus.*') ? 'bg-indigo-600 text-white font-bold' : 'text-gray-400 hover:bg-white/5 hover:text-white'">Ketersediaan Menu</Link>
                    <Link :href="route('expenses.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('expenses.*') ? 'bg-indigo-600 text-white font-bold' : 'text-gray-400 hover:bg-white/5 hover:text-white'">Keuangan & Pengeluaran</Link>
                </template>

                <template v-if="hasRole('Super Admin') || hasRole('CEO') || hasRole('Admin Cabang')">
                    <div class="pt-4 pb-2"><p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Layanan Pelanggan</p></div>
                    <Link :href="route('reservations-admin.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('reservations-admin.*') ? 'bg-indigo-600 text-white font-bold' : 'text-gray-400 hover:bg-white/5 hover:text-white'">Daftar Reservasi</Link>
                    <Link :href="route('feedbacks-admin.index')" class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-colors" :class="route().current('feedbacks-admin.*') ? 'bg-indigo-600 text-white font-bold' : 'text-gray-400 hover:bg-white/5 hover:text-white'">Ulasan & Laporan</Link>
                </template>

                <template v-if="hasRole('Kasir') || hasRole('Admin Cabang')">
                    <div class="pt-4 pb-2"><p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Transaksi</p></div>
                    <Link :href="route('pos.index')" class="flex items-center px-4 py-3 mt-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold shadow-lg hover:from-blue-600 hover:to-indigo-700 transition-all">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Buka POS Kasir
                    </Link>
                </template>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-20 bg-white/80 backdrop-blur-xl shadow-sm border-b border-gray-100 flex items-center justify-between px-8 z-10">
                <div class="text-2xl font-bold text-gray-800"><slot name="header" /></div>
                <div class="flex items-center">
                    <div class="ms-3 relative">
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent text-sm leading-4 font-bold rounded-full text-indigo-700 bg-indigo-50 hover:text-indigo-900 hover:bg-indigo-100 focus:outline-none transition ease-in-out duration-150 shadow-sm">
                                        <div class="w-8 h-8 rounded-full bg-indigo-200 mr-2 flex items-center justify-center text-indigo-800 font-extrabold">{{ user.name.charAt(0) }}</div>
                                        {{ user.name }}
                                        <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                    </button>
                                </span>
                            </template>
                            <template #content>
                                <DropdownLink :href="route('profile.edit')"> Profile Settings </DropdownLink>
                                <DropdownLink :href="route('logout')" method="post" as="button" class="text-red-600 font-semibold hover:bg-red-50">Log Out</DropdownLink>
                            </template>
                        </Dropdown>
                    </div>
                </div>
            </header>
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50/50 p-8"><slot /></main>
        </div>
    </div>
</template>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.1); border-radius: 20px; }
.custom-scrollbar:hover::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.2); }
</style>