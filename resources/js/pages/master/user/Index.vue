<template>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4 md:mb-0">Data Pengguna</h2>
            <div class="flex space-x-2 w-full md:w-auto">
                <div class="relative w-full md:w-64">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-2">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input v-model="search" @input="handleSearch" type="text" placeholder="Cari Nama / Username..."
                        class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-mahulu-blue" />
                </div>
                <button @click="openModal()" class="bg-mahulu-blue hover:bg-mahulu-blue-dark text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Tambah User
                </button>
            </div>
        </div>

        <!-- Tabel User -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role & Jabatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-if="loading" class="animate-pulse">
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Memuat data...</td>
                    </tr>
                    <tr v-for="user in items" :key="user.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full" :src="`https://ui-avatars.com/api/?name=${user.nama}&background=random`" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ user.nama }}</div>
                                    <div class="text-sm text-gray-500">{{ user.email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 capitalize">{{ formatRole(user.role) }}</div>
                            <div class="text-sm text-gray-500">{{ user.jabatan?.nama || '-' }}</div>
                            <div class="text-xs text-gray-500" v-if="user.pangkat_golongan">{{ user.pangkat_golongan }}</div>
                             <div class="text-xs text-gray-400 italic" v-if="user.bidang">({{ user.bidang }})</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                :class="user.status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
                                {{ user.status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button @click="openModal(user)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                            <button @click="confirmDelete(user.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="pagination.total > pagination.per_page" class="flex justify-between items-center mt-4 px-4">
             <div class="text-sm text-gray-700">
                Halaman {{ pagination.current_page }} dari {{ pagination.last_page }}
            </div>
            <div class="flex space-x-2">
                <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page <= 1" class="px-3 py-1 border rounded disabled:opacity-50">Prev</button>
                <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page >= pagination.last_page" class="px-3 py-1 border rounded disabled:opacity-50">Next</button>
            </div>
        </div>

        <!-- MODAL FORM USER -->
        <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal"></div>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-6 border-b pb-2">
                            {{ isEditMode ? 'Edit User' : 'Tambah User Baru' }}
                        </h3>
                        <form @submit.prevent="saveData">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Kolom Kiri -->
                                <div>
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                                        <input v-model="form.nama" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                                        <input v-model="form.username" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                                        <input v-model="form.email" type="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue" required>
                                    </div>
                                     <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">
                                            Password {{ isEditMode ? '(Kosongkan jika tidak diubah)' : '*' }}
                                        </label>
                                        <input v-model="form.password" type="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue" :required="!isEditMode" minlength="6">
                                    </div>
                                </div>
                                <!-- Kolom Kanan -->
                                <div>
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Role Aplikasi</label>
                                        <select v-model="form.role" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue" required>
                                            <option value="pegawai">Pegawai</option>
                                            <option value="kepala_bidang">Admin Bidang (Kepala Bidang)</option>
                                            <option value="superadmin">Superadmin</option>
                                        </select>
                                    </div>
                                    <!-- DROPDOWN RELASI JABATAN -->
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Jabatan Struktural</label>
                                        <select v-model="form.jabatan_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue">
                                            <option :value="null">-- Pilih Jabatan --</option>
                                            <option v-for="jab in jabatansList" :key="jab.id" :value="jab.id">
                                                {{ jab.nama }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Bidang / Unit Kerja</label>
                                        <input v-model="form.bidang" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue" placeholder="Contoh: Sekretariat / Bidang A">
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Pangkat / Golongan</label>
                                        <input v-model="form.pangkat_golongan" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue" placeholder="Contoh: Penata, (III/c)">
                                    </div>
                                     <div class="mb-4">
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Status Akun</label>
                                        <select v-model="form.status" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-mahulu-blue">
                                            <option :value="1">Aktif</option>
                                            <option :value="0">Nonaktif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse -mx-6 -mb-4 mt-6 border-t pt-4">
                                <button type="submit" :disabled="formLoading" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-mahulu-blue text-base font-medium text-white hover:bg-mahulu-blue-dark focus:outline-none sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                                    {{ formLoading ? 'Menyimpan...' : 'Simpan Data' }}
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
import { debounce } from 'lodash';

const items = ref([]);
const jabatansList = ref([]); // State untuk menyimpan daftar jabatan
const loading = ref(false);
const search = ref('');
const pagination = ref({ current_page: 1, last_page: 1, total: 0, per_page: 10 });
const showModal = ref(false);
const isEditMode = ref(false);
const formLoading = ref(false);
const editId = ref(null);

const form = reactive({
    nama: '',
    username: '',
    email: '',
    password: '',
    role: 'pegawai',
    jabatan_id: null,
    bidang: '',
    pangkat_golongan: '',
    status: 1
});

// --- Fetch Data ---
const fetchUsers = async (page = 1) => {
    loading.value = true;
    try {
        const response = await axios.get('/api/users', { params: { page, q: search.value } });
        items.value = response.data.data;
        pagination.value = response.data;
    } catch (error) {
        alert("Gagal mengambil data user.");
    } finally {
        loading.value = false;
    }
};

// --- Fetch Jabatans untuk Dropdown ---
// Kita ambil semua jabatan yang aktif untuk pilihan di form
const fetchJabatans = async () => {
    try {
        // Asumsi kita butuh semua data tanpa pagination untuk dropdown, 
        // atau bisa gunakan endpoint khusus jika datanya sangat banyak.
        // Untuk sekarang kita ambil halaman pertama atau sesuaikan endpoint API jika perlu 'all' data.
        const response = await axios.get('/api/jabatans?per_page=100'); 
        jabatansList.value = response.data.data;
    } catch (error) {
        console.error("Gagal memuat data jabatan.");
    }
};

const handleSearch = debounce(() => fetchUsers(1), 300);
const changePage = (page) => { if (page >= 1 && page <= pagination.value.last_page) fetchUsers(page); };

const openModal = (item = null) => {
    if (item) {
        isEditMode.value = true;
        editId.value = item.id;
        form.nama = item.nama;
        form.username = item.username;
        form.email = item.email;
        form.password = ''; // Password dikosongkan saat edit mode
        form.role = item.role;
        form.jabatan_id = item.jabatan_id;
        form.bidang = item.bidang;
        form.pangkat_golongan = item.pangkat_golongan || '';
        form.status = item.status;
    } else {
        isEditMode.value = false;
        editId.value = null;
        resetForm();
    }
    showModal.value = true;
};

const closeModal = () => showModal.value = false;
const resetForm = () => {
    form.nama = ''; form.username = ''; form.email = ''; form.password = '';
    form.role = 'pegawai'; form.jabatan_id = null; form.bidang = ''; form.pangkat_golongan = ''; form.status = 1;
};

const saveData = async () => {
    formLoading.value = true;
    try {
        if (isEditMode.value) {
            await axios.put(`/api/users/${editId.value}`, form);
        } else {
            await axios.post('/api/users', form);
        }
        closeModal();
        fetchUsers(pagination.value.current_page);
        alert("Berhasil menyimpan data user!");
    } catch (error) {
        // Menampilkan pesan error validasi jika ada
        let msg = "Gagal menyimpan data.";
        if (error.response?.data?.message) msg = error.response.data.message;
        if (error.response?.data?.errors) {
             msg += "\n" + Object.values(error.response.data.errors).flat().join("\n");
        }
        alert(msg);
    } finally {
        formLoading.value = false;
    }
};

const confirmDelete = async (id) => {
    if (confirm("Yakin ingin menghapus user ini?")) {
        try {
            await axios.delete(`/api/users/${id}`);
            fetchUsers(pagination.value.current_page);
        } catch (error) {
             alert(error.response?.data?.message || "Gagal menghapus data.");
        }
    }
};

const formatRole = (role) => role ? role.replace('_', ' ') : '';

onMounted(() => {
    fetchUsers();
    fetchJabatans(); // Muat data jabatan saat halaman dibuka
});
</script>