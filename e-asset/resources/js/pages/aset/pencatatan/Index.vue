<template>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <!-- Header Halaman & Pencarian -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
             <h2 class="text-2xl font-semibold text-gray-800 mb-4 md:mb-0">Data Aset</h2>
            <div class="flex space-x-2 w-full md:w-auto">
                <div class="relative w-full md:w-64">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-2">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-mahulu-blue" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input v-model="search" @input="handleSearch" type="text" placeholder="Cari Nama / Kode Barang..."
                        class="w-full pl-10 pr-4 py-2 border-2 border-blue-200 bg-blue-50/30 rounded-lg focus:outline-none focus:border-mahulu-blue focus:bg-white transition-all duration-300 text-gray-700" />
                </div>
                <!-- TOMBOL TAMBAH ASET DIKEMBALIKAN KE SINI -->
                <router-link to="/aset/pencatatan/create" class="bg-mahulu-blue hover:bg-mahulu-blue-dark text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Tambah Aset
                </router-link>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="overflow-x-auto bg-white rounded-xl border border-blue-100 shadow-sm">
            <table class="min-w-full divide-y divide-blue-100">
                <thead class="bg-blue-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase tracking-wider">Kode Barang</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase tracking-wider">Foto</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase tracking-wider">Nama Aset</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase tracking-wider">Dibuat Oleh</th>
                        <th scope="col" class="hidden md:table-cell px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase tracking-wider">Jumlah</th>
                        <th scope="col" class="hidden md:table-cell px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase tracking-wider">Harga</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-mahulu-blue uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-blue-50">
                     <tr v-if="loading">
                        <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500 bg-gray-50">
                            <div class="flex justify-center items-center flex-col">
                                <svg class="animate-spin h-8 w-8 text-mahulu-blue mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span class="font-medium text-mahulu-blue">Sedang memuat data aset...</span>
                            </div>
                        </td>
                    </tr>
                    <tr v-else-if="items.length === 0">
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400 flex flex-col items-center bg-gray-50 rounded-b-xl">
                            <p class="text-lg font-medium text-gray-600">Belum ada data aset.</p>
                        </td>
                    </tr>

                    <tr v-for="(item, index) in items" :key="item.id" class="hover:bg-blue-50/50 transition-colors duration-200" :class="{'bg-gray-50/30': index % 2 === 1}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-bold text-mahulu-blue bg-blue-100 px-2 py-1 rounded-md">
                                {{ item.kode_barang }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                             <div v-if="item.foto_url" class="h-12 w-12 rounded-lg border border-blue-200 overflow-hidden bg-gray-100 group">
                                <img :src="item.foto_url" alt="Foto Aset" class="h-full w-full object-cover cursor-pointer group-hover:scale-110 transition-transform duration-300" @click="showImagePreview(item.foto_url)">
                            </div>
                            <div v-else class="h-12 w-12 rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-800 truncate max-w-[180px]" :title="item.nama">{{ item.nama }}</div>
                             <div class="text-xs text-gray-500 mt-1 flex items-center space-x-2">
                                <span v-if="item.kode_asset?.nama" class="bg-yellow-100 text-yellow-800 px-1.5 py-0.5 rounded truncate max-w-[120px]" :title="item.kode_asset.nama">
                                    {{ item.kode_asset.nama }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                             <div class="flex items-center" :title="item.pembuat?.nama">
                                <div class="flex-shrink-0 h-8 w-8 bg-blue-100 text-mahulu-blue rounded-full flex items-center justify-center font-bold text-xs mr-2">
                                    {{ getInitials(item.pembuat?.nama) }}
                                </div>
                                <span class="font-medium text-gray-700 truncate max-w-[100px]">{{ item.pembuat?.nama || 'Sistem' }}</span>
                            </div>
                        </td>
                         <td class="hidden md:table-cell px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ item.jumlah }}
                        </td>
                        <td class="hidden md:table-cell px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                            {{ formatCurrency(item.harga) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex justify-end items-center space-x-2">
                                <button v-if="item.qr_url" @click="showQrModal(item)" class="text-gray-600 hover:text-mahulu-blue bg-gray-100 hover:bg-blue-100 p-2 rounded-lg transition-colors" title="Lihat QR Code">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                    </svg>
                                </button>
                                
                                <router-link :to="`/aset/pencatatan/${item.id}/edit`" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-lg transition-colors" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </router-link>
                                <button @click="confirmDelete(item.id)" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors" title="Hapus">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="pagination.total > pagination.per_page" class="flex flex-col md:flex-row justify-between items-center mt-6 text-gray-700">
            <div class="text-sm mb-2 md:mb-0">
                Hal. <span class="font-medium">{{ pagination.current_page }}</span> dari <span class="font-medium">{{ pagination.last_page }}</span> (Total: {{ pagination.total }})
            </div>
            <div class="inline-flex shadow-sm rounded-md isolate" role="group">
                 <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page <= 1" 
                    class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-blue-200 rounded-l-lg hover:bg-blue-50 hover:text-mahulu-blue focus:z-10 focus:ring-2 focus:ring-mahulu-blue disabled:opacity-50 disabled:bg-gray-100">Prev</button>
                <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page >= pagination.last_page"
                    class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border-t border-b border-r border-blue-200 rounded-r-lg hover:bg-blue-50 hover:text-mahulu-blue focus:z-10 focus:ring-2 focus:ring-mahulu-blue disabled:opacity-50 disabled:bg-gray-100">Next</button>
            </div>
        </div>

        <!-- MODAL PREVIEW FOTO -->
        <div v-if="previewImageUrl" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-80 p-4 backdrop-blur-sm" @click="previewImageUrl = null">
            <div class="relative max-w-4xl max-h-full p-1">
                <img :src="previewImageUrl" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl">
                <button class="absolute -top-3 -right-3 bg-white text-gray-800 rounded-full p-1.5 shadow-lg hover:bg-gray-100" @click="previewImageUrl = null">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>

        <!-- MODAL QR CODE -->
        <div v-if="qrModal.show" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70 p-4 backdrop-blur-sm" @click="closeQrModal">
            <div class="bg-white p-6 rounded-2xl shadow-2xl max-w-sm w-full text-center relative" @click.stop>
                <button class="absolute top-3 right-3 text-gray-400 hover:text-gray-600" @click="closeQrModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
                
                <h3 class="text-lg font-bold text-gray-800 mb-1">{{ qrModal.nama }}</h3>
                <p class="text-sm text-mahulu-blue font-mono mb-4 bg-blue-50 inline-block px-2 rounded">{{ qrModal.kode }}</p>
                
                <div class="bg-white p-2 border-2 border-dashed border-gray-200 rounded-xl inline-block mb-4">
                    <img :src="qrModal.url" alt="QR Code" class="w-48 h-48 mx-auto">
                </div>

                <div class="flex justify-center space-x-3">
                    <a :href="qrModal.url" download="qrcode.svg" class="flex items-center px-4 py-2 bg-mahulu-blue text-white rounded-lg hover:bg-mahulu-blue-dark transition-colors text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download QR
                    </a>
                     <button @click="printQr" class="flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Print
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';
import { debounce } from 'lodash';

const items = ref([]);
const loading = ref(false);
const search = ref('');
const pagination = ref({ current_page: 1, last_page: 1, total: 0, per_page: 10, from: 0, to: 0 });
const previewImageUrl = ref(null);

// State untuk QR Modal
const qrModal = reactive({
    show: false,
    url: '',
    nama: '',
    kode: ''
});

const showImagePreview = (url) => { previewImageUrl.value = url; };

const showQrModal = (item) => {
    qrModal.url = item.qr_url;
    qrModal.nama = item.nama;
    qrModal.kode = item.kode_barang;
    qrModal.show = true;
};

const closeQrModal = () => { qrModal.show = false; };

const printQr = () => {
    const win = window.open('');
    win.document.write(`<img src="${qrModal.url}" style="width: 300px; display: block; margin: 20px auto;" onload="window.print();window.close()" />`);
    win.document.close();
}

const fetchData = async (page = 1) => {
    loading.value = true;
    try {
        const response = await axios.get('/api/barangs', { params: { page, q: search.value } });
        items.value = response.data.data;
        pagination.value = {
            current_page: response.data.current_page,
            last_page: response.data.last_page,
            total: response.data.total,
            per_page: response.data.per_page,
            from: response.data.from,
            to: response.data.to
        };
    } catch (error) { console.error("Fetch error:", error); } 
    finally { loading.value = false; }
};

const handleSearch = debounce(() => { fetchData(1); }, 300);
const changePage = (page) => { if (page >= 1 && page <= pagination.value.last_page) { fetchData(page); } };
const confirmDelete = async (id) => {
    if (confirm("Hapus aset ini?")) {
        try { await axios.delete(`/api/barangs/${id}`); fetchData(pagination.value.current_page); }
        catch (error) { alert("Gagal menghapus."); }
    }
};
const formatCurrency = (value) => { if (!value) return 'Rp 0'; return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value); };
const getInitials = (name) => { if (!name) return '??'; return name.match(/(^\S\S?|\b\S)?/g).join("").match(/(^\S|\S$)?/g).join("").toUpperCase(); }

onMounted(() => { fetchData(); });
</script>