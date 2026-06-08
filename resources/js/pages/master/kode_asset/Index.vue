<template>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <!-- Header Halaman & Tombol Tambah -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4 md:mb-0">Master Kode Aset</h2>
            <div class="flex space-x-2 w-full md:w-auto">
                <!-- Search Input -->
                <div class="relative w-full md:w-64">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-2">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input v-model="search" @input="handleSearch" type="text" placeholder="Cari Kode / Nama..."
                        class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-mahulu-blue" />
                </div>
                <!-- Tombol Tambah -->
                <button @click="openModal()" class="bg-mahulu-blue hover:bg-mahulu-blue-dark text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Tambah
                </button>
            </div>
        </div>

        <!-- Tabel Data (Responsive) -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe (Level)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Aset</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-if="loading" class="animate-pulse">
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Memuat data...</td>
                    </tr>
                    <tr v-else-if="items.length === 0">
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada data ditemukan.</td>
                    </tr>
                    <tr v-for="item in items" :key="item.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ item.kode }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ item.tipe }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ item.nama }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button @click="openModal(item)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            <button @click="confirmDelete(item.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Sederhana -->
        <div v-if="pagination.total > pagination.per_page" class="flex justify-between items-center mt-4">
            <div class="text-sm text-gray-700">
                Menampilkan {{ pagination.from }} - {{ pagination.to }} dari {{ pagination.total }} data
            </div>
            <div class="flex space-x-2">
                <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page <= 1" class="px-3 py-1 border rounded disabled:opacity-50">Prev</button>
                <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page >= pagination.last_page" class="px-3 py-1 border rounded disabled:opacity-50">Next</button>
            </div>
        </div>

        <!-- MODAL FORM (Tambah/Edit) -->
        <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Overlay Background -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="closeModal"></div>

                <!-- Modal Content -->
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                            {{ isEditMode ? 'Edit Kode Aset' : 'Tambah Kode Aset Baru' }}
                        </h3>
                        <form @submit.prevent="saveData">
                             <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Tipe (Level)</label>
                                <select v-model="form.tipe" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    <option value="">Pilih Level</option>
                                    <option value="kode_1">kode_1 (Kelompok Utama)</option>
                                    <option value="kode_2">kode_2 (Sub Kelompok)</option>
                                    <option value="kode_3">kode_3</option>
                                    <option value="kode_4">kode_4</option>
                                    <option value="kode_5">kode_5</option>
                                    <option value="kode_6">kode_6 (Barang)</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Kode</label>
                                <input v-model="form.kode" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: .1.2" required>
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Aset</label>
                                <input v-model="form.nama" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Nama Aset" required>
                            </div>
                             <!-- Tombol Aksi Modal -->
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse -mx-6 -mb-4 mt-6">
                                <button type="submit" :disabled="formLoading" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-mahulu-blue text-base font-medium text-white hover:bg-mahulu-blue-dark focus:outline-none sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                                    {{ formLoading ? 'Menyimpan...' : 'Simpan' }}
                                </button>
                                <button @click="closeModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';
import { debounce } from 'lodash'; // Kita butuh lodash untuk debounce search agar tidak spam API

// --- STATE ---
const items = ref([]);
const loading = ref(false);
const search = ref('');
const pagination = ref({
    current_page: 1,
    last_page: 1,
    total: 0,
    per_page: 10,
    from: 0,
    to: 0
});

// Modal & Form State
const showModal = ref(false);
const isEditMode = ref(false);
const formLoading = ref(false);
const editId = ref(null);
const form = reactive({
    tipe: '',
    kode: '',
    nama: '',
    keterangan: ''
});

// --- METHODS ---

// Fetch Data dari API
const fetchData = async (page = 1) => {
    loading.value = true;
    try {
        const response = await axios.get('/api/kode-assets', {
            params: {
                page: page,
                q: search.value
            }
        });
        items.value = response.data.data;
        // Update pagination state
        pagination.value = {
            current_page: response.data.current_page,
            last_page: response.data.last_page,
            total: response.data.total,
            per_page: response.data.per_page,
            from: response.data.from,
            to: response.data.to
        };
    } catch (error) {
        console.error("Gagal mengambil data:", error);
        alert("Terjadi kesalahan saat mengambil data.");
    } finally {
        loading.value = false;
    }
};

// Search dengan Debounce (menunggu user selesai mengetik 300ms)
const handleSearch = debounce(() => {
    fetchData(1); // Reset ke halaman 1 saat mencari
}, 300);

// Pagination Change
const changePage = (page) => {
    if (page >= 1 && page <= pagination.value.last_page) {
        fetchData(page);
    }
};

// Modal Actions
const openModal = (item = null) => {
    if (item) {
        // Edit Mode
        isEditMode.value = true;
        editId.value = item.id;
        form.tipe = item.tipe;
        form.kode = item.kode;
        form.nama = item.nama;
        form.keterangan = item.keterangan;
    } else {
        // Add Mode
        isEditMode.value = false;
        editId.value = null;
        resetForm();
    }
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    resetForm();
};

const resetForm = () => {
    form.tipe = '';
    form.kode = '';
    form.nama = '';
    form.keterangan = '';
};

// CRUD Actions
const saveData = async () => {
    formLoading.value = true;
    try {
        if (isEditMode.value) {
            await axios.put(`/api/kode-assets/${editId.value}`, form);
            alert("Data berhasil diperbarui!");
        } else {
            await axios.post('/api/kode-assets', form);
            alert("Data berhasil ditambahkan!");
        }
        closeModal();
        fetchData(pagination.value.current_page); // Refresh data di halaman yang sama
    } catch (error) {
        console.error("Gagal menyimpan data:", error);
        alert("Gagal menyimpan data. Periksa inputan Anda.");
    } finally {
        formLoading.value = false;
    }
};

const confirmDelete = async (id) => {
    if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        try {
            await axios.delete(`/api/kode-assets/${id}`);
            alert("Data berhasil dihapus!");
            fetchData(pagination.value.current_page);
        } catch (error) {
             console.error("Gagal menghapus data:", error);
             alert("Gagal menghapus data.");
        }
    }
};

// --- LIFECYCLE ---
onMounted(() => {
    fetchData();
});
</script>