<template>
    <div class="flex h-screen bg-gray-100">
        <!-- Overlay untuk Mobile saat Sidebar terbuka -->
        <div :class="sidebarOpen ? 'block' : 'hidden'" @click="sidebarOpen = false"
            class="fixed inset-0 z-20 transition-opacity bg-black opacity-50 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'"
            class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-mahulu-blue lg:translate-x-0 lg:static lg:inset-0 flex flex-col">
            
            <!-- Sidebar Header -->
            <div class="flex items-center justify-center h-16 bg-mahulu-blue-dark px-4">
                <div class="flex items-center space-x-2">
                     <!-- Ikon Sederhana -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-mahulu-yellow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span class="text-xl font-bold text-white">Asset Mahulu</span>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

                <!-- Menu Dashboard (Semua User) -->
                <router-link to="/dashboard" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light hover:text-white"
                    active-class="bg-mahulu-blue-light font-semibold shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span class="mx-4 font-medium">Dashboard</span>
                </router-link>

                <!-- GROUP: MASTER DATA (Hanya Superadmin) -->
                <div v-if="authStore.isSuperAdmin" class="pt-4 pb-1">
                    <p class="px-4 text-xs font-semibold text-gray-300 uppercase tracking-wider">Master Data</p>
                </div>
                <router-link v-if="authStore.isSuperAdmin" to="/master/kode-aset" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light"
                    active-class="bg-mahulu-blue-light font-semibold">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span class="mx-4 font-medium">Kode Aset</span>
                </router-link>
                 <router-link v-if="authStore.isSuperAdmin" to="/master/jabatan" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light"
                    active-class="bg-mahulu-blue-light font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span class="mx-4 font-medium">Jabatan</span>
                </router-link>
                 <router-link v-if="authStore.isSuperAdmin" to="/master/users" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light"
                    active-class="bg-mahulu-blue-light font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="mx-4 font-medium">Data User</span>
                </router-link>

                <!-- GROUP: MENU UTAMA -->
                <div class="pt-4 pb-1">
                    <p class="px-4 text-xs font-semibold text-gray-300 uppercase tracking-wider">Menu Utama</p>
                </div>
                <!-- Pencatatan (Superadmin & Admin Bidang) -->
                <router-link v-if="authStore.isAdminOrSuper" to="/aset/pencatatan" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light"
                    active-class="bg-mahulu-blue-light font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span class="mx-4 font-medium">Pencatatan Aset</span>
                </router-link>

        
                <!-- Pemanfaatan / Peminjaman (Semua User, tapi nama menu beda) -->
                <router-link to="/aset/pemanfaatan" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light"
                    active-class="bg-mahulu-blue-light font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="mx-4 font-medium">
                        <!-- Tampilkan nama menu berbeda berdasarkan role -->
                        {{ authStore.isPegawai ? 'Aset Saya' : 'Pemanfaatan Aset' }}
                    </span>
                </router-link>

                <div v-if="authStore.isAdminOrSuper" class="pt-4 pb-1">
                    <p class="px-4 text-xs font-semibold text-gray-300 uppercase tracking-wider">Resume</p>
                </div>
                <router-link v-if="authStore.isAdminOrSuper" to="/resume/pakta-integritas" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light"
                    active-class="bg-mahulu-blue-light font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="mx-4 font-medium">Fakta Integritas</span>
                </router-link>

                 <!-- Pengembalian (Superadmin & Admin Bidang) -->
                 <!-- <router-link v-if="authStore.isAdminOrSuper" to="/aset/pengembalian" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light"
                    active-class="bg-mahulu-blue-light font-semibold">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z" />
                    </svg>
                    <span class="mx-4 font-medium">Pengembalian</span>
                </router-link> -->

                 <!-- Resume (Superadmin & Admin Bidang) -->
                 <!-- <router-link v-if="authStore.isAdminOrSuper" to="/laporan/resume" @click="sidebarOpen = false"
                    class="flex items-center px-4 py-3 text-white transition-colors duration-200 transform rounded-lg hover:bg-mahulu-blue-light"
                    active-class="bg-mahulu-blue-light font-semibold">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="mx-4 font-medium">Resume / Laporan</span>
                </router-link> -->

            </nav>

            <!-- Sidebar Footer (Logout) -->
            <div class="p-4 bg-mahulu-blue-dark flex-shrink-0">
                 <button @click="handleLogout" class="w-full flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </div>
        </aside>

        <!-- Main Content Container -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header Responsif -->
            <header class="flex justify-between items-center py-3 px-4 sm:px-6 bg-white border-b-2 border-mahulu-yellow shadow-sm z-10">
                <div class="flex items-center">
                    <!-- Tombol Hamburger (Hanya muncul di Mobile) -->
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden mr-3">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20M4 12H20M4 18H11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    
                    <!-- Judul Halaman Dinamis -->
                     <h1 class="text-xl sm:text-2xl font-semibold text-gray-800 truncate max-w-[200px] sm:max-w-none">
                        {{ $route.name }}
                    </h1>
                </div>

                <!-- Profil User -->
                <div class="flex items-center">
                     <div class="flex flex-col text-right mr-3 hidden sm:block">
                         <span class="text-sm font-semibold text-gray-800 leading-none">{{ user?.nama || 'Pengguna' }}</span>
                         <span class="text-xs text-gray-500 leading-none mt-1 capitalize">{{ formatRole(user?.role) }}</span>
                     </div>
                     <img class="h-9 w-9 sm:h-10 sm:w-10 rounded-full object-cover border-2 border-mahulu-blue shadow-sm" 
                          :src="`https://ui-avatars.com/api/?name=${user?.nama || 'User'}&background=005b96&color=fff&bold=true`" 
                          alt="User avatar">
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 sm:p-6">
                <!-- Slot untuk konten halaman -->
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';

const authStore = useAuthStore();
const router = useRouter();
const user = computed(() => authStore.user);

// State untuk sidebar mobile
const sidebarOpen = ref(false);

const handleLogout = async () => {
    sidebarOpen.value = false; // Tutup sidebar jika logout dari mobile
    await authStore.logout();
    router.push({ name: 'Login' });
};

// Helper untuk memformat role agar lebih enak dibaca
const formatRole = (role) => {
    if (!role) return '';
    return role.replace('_', ' ');
}
</script>