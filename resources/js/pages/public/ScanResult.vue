<template>
    <div class="min-h-screen bg-gray-100 flex flex-col justify-center items-center p-4">
        <!-- Logo & Judul Aplikasi -->
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-mahulu-blue text-white rounded-full flex items-center justify-center mb-4 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-mahulu-blue tracking-tight">Asset Bappelitbangda Mahulu</h1>
            <p class="text-gray-500 text-sm mt-2">Informasi Detail Aset</p>
        </div>

        <!-- LOADING STATE -->
        <div v-if="loading" class="bg-white p-8 rounded-2xl shadow-xl flex flex-col items-center">
            <svg class="animate-spin h-10 w-10 text-mahulu-blue mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-gray-600 font-medium">Memindai data aset...</p>
        </div>

        <!-- ERROR STATE -->
        <div v-else-if="error" class="bg-white p-8 rounded-2xl shadow-xl text-center max-w-md w-full border-t-4 border-red-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-red-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Data Tidak Ditemukan</h3>
            <p class="text-gray-600 mb-6">{{ error }}</p>
            <router-link to="/login" class="px-6 py-2 bg-mahulu-blue text-white rounded-full font-medium hover:bg-mahulu-blue-dark transition-colors shadow-md">
                Ke Halaman Login
            </router-link>
        </div>

        <!-- MAIN CARD (DATA ASET) -->
        <div v-else class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-md w-full relative">
            <!-- Bagian Foto -->
            <div class="relative h-64 sm:h-80 bg-gray-900 group overflow-hidden">
                <img v-if="item.foto_url" 
                     :src="item.foto_url" 
                     :alt="item.nama" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 cursor-zoom-in"
                     @click="showImageModal = true">
                
                <div v-else class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm font-medium mt-2">Foto tidak tersedia</span>
                </div>

                <!-- Overlay Hint saat Hover (Hanya jika ada foto) -->
                <div v-if="item.foto_url" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 pointer-events-none">
                    <span class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center bg-black/50 px-3 py-1 rounded-full text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                        </svg>
                        Lihat Detail Foto
                    </span>
                </div>
                
                <!-- Badge Status -->
                <div class="absolute top-4 right-4 z-10">
                    <span class="px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-full shadow-lg backdrop-blur-sm"
                        :class="{
                            'bg-green-500/90 text-white': item.status === 'tersedia',
                            'bg-yellow-500/90 text-white': item.status === 'dipinjam',
                            'bg-red-600/90 text-white': item.status === 'rusak' || item.status === 'hilang'
                        }">
                        {{ item.status }}
                    </span>
                </div>
            </div>

            <!-- Bagian Konten (Informasi Aset) -->
            <div class="p-6 sm:p-8">
                <!-- Judul & Kode -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 leading-tight">{{ item.nama }}</h2>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <span class="bg-blue-100 text-mahulu-blue text-xs font-mono font-semibold px-2.5 py-1 rounded-md border border-blue-200">
                            {{ item.kode_barang }}
                        </span>
                        <span v-if="item.kode_asset?.nama" class="text-xs text-gray-600 bg-gray-100 px-2.5 py-1 rounded-md border border-gray-200 truncate max-w-[200px]">
                            {{ item.kode_asset.nama }}
                        </span>
                    </div>
                </div>

                <!-- Detail Informasi -->
                <div class="space-y-4 border-t border-gray-100 pt-6">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 text-sm font-medium">Harga Perolehan</span>
                        <span class="text-lg font-bold text-mahulu-green">{{ formatCurrency(item.harga) }}</span>
                    </div>

                    <!-- Created By (Penanggung Jawab) -->
                    <div class="flex flex-col bg-blue-50 p-4 rounded-xl border border-blue-100">
                        <span class="text-xs font-bold text-mahulu-blue uppercase tracking-wider mb-2">Penanggung Jawab Aset</span>
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-white flex items-center justify-center text-mahulu-blue font-bold shadow-sm mr-3 border border-blue-100">
                                {{ getInitials(item.penanggung_jawab?.split(' (')[0]) }}
                            </div>
                            <span class="text-gray-800 font-medium text-sm leading-tight">
                                {{ item.penanggung_jawab }}
                            </span>
                        </div>
                    </div>

                    <!-- Informasi Tambahan (Grid) -->
                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <div class="bg-gray-50 p-3 rounded-lg text-center border border-gray-100">
                            <span class="block text-xs text-gray-400 uppercase font-semibold">Jumlah</span>
                            <span class="block text-gray-800 font-bold mt-1">{{ item.jumlah }} Unit</span>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg text-center border border-gray-100">
                            <span class="block text-xs text-gray-400 uppercase font-semibold">Asal Usul</span>
                            <span class="block text-gray-800 font-bold mt-1 truncate px-1" :title="item.asal_usul">{{ item.asal_usul || '-' }}</span>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    <div v-if="item.ket" class="mt-4">
                        <p class="text-xs text-gray-500 mb-1 ml-1 font-medium">Keterangan Tambahan:</p>
                        <div class="text-sm text-gray-700 italic bg-yellow-50/50 p-3 rounded-lg border border-yellow-100">
                            "{{ item.ket }}"
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Kartu -->
            <div class="bg-gray-50 px-6 py-4 text-center border-t border-gray-100">
                <p class="text-xs text-gray-400">
                    <br>© {{ new Date().getFullYear() }} Asset Bappelitbangda Mahulu.
                </p>
            </div>
        </div>

        <!-- MODAL POPUP IMAGE (LIGHTBOX) -->
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="showImageModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-95 p-4 backdrop-blur-sm" @click="showImageModal = false">
                <!-- Tombol Close -->
                <button class="absolute top-4 right-4 z-50 bg-white/10 text-white hover:bg-white/30 rounded-full p-2 transition-all duration-200 focus:outline-none" @click="showImageModal = false">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Container Gambar -->
                <div class="relative max-w-5xl w-full h-full flex items-center justify-center p-2" @click.stop>
                     <Transition
                        enter-active-class="transition duration-300 ease-out delay-150"
                        enter-from-class="opacity-0 scale-95"
                        enter-to-class="opacity-100 scale-100"
                        leave-active-class="transition duration-200 ease-in"
                        leave-from-class="opacity-100 scale-100"
                        leave-to-class="opacity-0 scale-95"
                    >
                        <img v-if="showImageModal" :src="item.foto_url" :alt="item.nama" class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl ring-1 ring-white/20">
                    </Transition>
                </div>
                 <!-- Caption di Modal -->
                <div class="absolute bottom-4 left-0 right-0 text-center text-white/80 text-sm px-4 pointer-events-none">
                    {{ item.nama }}
                </div>
            </div>
        </Transition>

    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const loading = ref(true);
const error = ref(null);
const item = ref({});
const showImageModal = ref(false); // State untuk modal gambar

const formatCurrency = (value) => {
    if (!value) return 'Rp 0';
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
};

const getInitials = (name) => {
    if (!name || name === 'Sistem') return 'SYS';
    return name.match(/(^\S\S?|\b\S)?/g).join("").match(/(^\S|\S$)?/g).join("").toUpperCase();
}

onMounted(async () => {
    const id = route.params.id;
    if (!id) {
        error.value = "Kode QR tidak valid.";
        loading.value = false;
        return;
    }

    try {
        const response = await axios.get(`/api/public/scan/${id}`);
        item.value = response.data.data;
    } catch (err) {
        console.error("Scan error:", err);
        if (err.response && err.response.status === 404) {
            error.value = "Maaf, aset tidak ditemukan di database kami.";
        } else {
            error.value = "Terjadi kesalahan jaringan saat memuat data.";
        }
    } finally {
        setTimeout(() => { loading.value = false; }, 500);
    }
});
</script>