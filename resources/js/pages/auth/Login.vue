<template>
    <!-- Container utama menggunakan flex-col agar footer bisa didorong ke bawah -->
    <div class="min-h-screen flex flex-col bg-gray-50">
        <!-- Bagian tengah (Form) akan mengisi ruang kosong (flex-grow) -->
        <div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-2xl border-t-4 border-mahulu-yellow">
                <div class="text-center">
                    <!-- Logo atau Ikon -->
                    <div class="mx-auto h-16 w-16 bg-mahulu-blue text-white rounded-full flex items-center justify-center mb-4 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h2 class="mt-2 text-3xl font-extrabold text-gray-900 tracking-tight">
                        Asset Mahulu
                    </h2>
                    <p class="mt-2 text-sm font-medium text-mahulu-blue">
                        Bappelitbangda Kabupaten Mahakam Ulu
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Sistem Informasi Manajemen Aset Daerah
                    </p>
                </div>

                <form class="mt-8 space-y-6" @submit.prevent="handleLogin">
                    <!-- Notifikasi Error -->
                    <div v-if="authStore.error" class="rounded-md bg-red-50 p-4 border-l-4 border-red-500 animate-pulse">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Login Gagal</h3>
                                <div class="mt-1 text-sm text-red-700">
                                    <p>{{ authStore.error }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-md shadow-sm -space-y-px">
                        <div class="mb-4">
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input id="username" name="username" type="text" required v-model="form.username"
                                    class="focus:ring-mahulu-blue focus:border-mahulu-blue block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3 transition duration-150 ease-in-out"
                                    placeholder="Masukkan username Anda">
                            </div>
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input id="password" name="password" type="password" required v-model="form.password"
                                    class="focus:ring-mahulu-blue focus:border-mahulu-blue block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3 transition duration-150 ease-in-out"
                                    placeholder="Masukkan password Anda">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember-me" name="remember-me" type="checkbox"
                                class="h-4 w-4 text-mahulu-blue focus:ring-mahulu-blue border-gray-300 rounded cursor-pointer">
                            <label for="remember-me" class="ml-2 block text-sm text-gray-900 cursor-pointer">
                                Ingat saya
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="#" class="font-medium text-mahulu-blue hover:text-mahulu-blue-dark transition duration-150 ease-in-out">
                                Lupa password?
                            </a>
                        </div>
                    </div>

                    <div>
                        <button type="submit" :disabled="authStore.loading"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-md text-white bg-mahulu-blue hover:bg-mahulu-blue-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-mahulu-blue transition duration-150 ease-in-out disabled:opacity-70 disabled:cursor-not-allowed shadow-md hover:shadow-lg transform hover:-translate-y-0.5 active:translate-y-0">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <!-- Ikon Gembok saat normal -->
                                <svg v-if="!authStore.loading" class="h-5 w-5 text-mahulu-blue-light group-hover:text-mahulu-blue-dark transition ease-in-out duration-150" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                                <!-- Spinner Loading saat proses login -->
                                <svg v-else class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                            {{ authStore.loading ? 'Sedang Masuk...' : 'Masuk ke Aplikasi' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer: Gunakan padding vertikal (py-4) agar tidak terlalu mepet -->
        <div class="py-6 text-center text-gray-500 text-xs">
            &copy; {{ new Date().getFullYear() }} Bappelitbangda Kabupaten Mahakam Ulu. All rights reserved.
            <br>Dikembangkan oleh Tim IT.
        </div>
    </div>
</template>

<script setup>
import { reactive } from 'vue';
import { useAuthStore } from '../../stores/auth';

const authStore = useAuthStore();

// State lokal untuk form input
const form = reactive({
    username: '',
    password: '',
});

// Fungsi yang dipanggil saat form disubmit
const handleLogin = async () => {
    // Memanggil action login di Pinia store
    await authStore.login(form);
};
</script>