<template>
    <div>
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Selamat Datang, {{ user.nama }}!</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <!-- Card Statistik Contoh -->
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-mahulu-blue">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-mahulu-blue bg-opacity-10 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-mahulu-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Aset</p>
                        <p class="text-lg font-semibold text-gray-700">1,245 Unit</p>
                    </div>
                </div>
            </div>
             <!-- Tambahkan card lain sesuai role user nanti -->
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-4">Aktivitas Terbaru</h3>
            <p class="text-gray-500">Belum ada aktivitas terbaru.</p>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useAuthStore } from '../stores/auth';

const authStore = useAuthStore();
const user = computed(() => authStore.user);
</script>