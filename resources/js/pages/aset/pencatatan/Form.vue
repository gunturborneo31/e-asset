<template>
    <div class="bg-white p-6 rounded-lg shadow-md max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
             <h2 class="text-2xl font-semibold text-gray-800">
                {{ isEditMode ? 'Edit Aset' : 'Tambah Aset Baru' }}
            </h2>
            <div v-if="pageLoading" class="flex items-center text-mahulu-blue">
                <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                Memuat Data...
            </div>
        </div>

        <form v-if="!pageLoading" @submit.prevent="submitForm" class="space-y-6">
            <!-- Klasifikasi Aset -->
            <div class="bg-gray-50 p-4 rounded-lg border">
                <h3 class="text-lg font-medium text-gray-700 mb-3">Klasifikasi Aset</h3>
                <CascadingKodeAsset 
                    v-model="form.kode_barang_base" 
                    :initial-value="initialKodeAsset" 
                />
            </div>

            <!-- Grid Informasi Utama -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                    <input v-model="form.nama" type="text" required 
                        class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Merek</label>
                    <input v-model="form.merek" type="text"
                        class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                    <input v-model="form.tipe" type="text"
                        class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                    <select v-model="form.kondisi"
                        class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white">
                        <option value="">Pilih Kondisi</option>
                        <option value="baik">Baik</option>
                        <option value="kurang_baik">Kurang Baik</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi</label>
                    <textarea v-model="form.spesifikasi" rows="2"
                        class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white"></textarea>
                </div>
            </div>

            <!-- Informasi Pengadaan -->
            <div class="bg-gray-50 p-4 rounded-lg border">
                <h3 class="text-lg font-medium text-gray-700 mb-3">Informasi Pengadaan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Unit <span class="text-red-500">*</span></label>
                    <input v-model.number="form.jumlah" type="number" min="1" required 
                        class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white">
                </div>
                 <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Satuan (Rp)</label>
                    <input v-model.number="form.harga" type="number" min="0" 
                        class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Asal Usul Perolehan</label>
                    <input v-model="form.asal_usul" type="text" 
                        class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white">
                </div>
                </div>
            </div>

            <!-- Input Keterangan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan</label>
                <textarea v-model="form.ket" rows="3" 
                    class="w-full border-2 border-blue-200 rounded-lg shadow-sm focus:border-mahulu-blue focus:ring focus:ring-mahulu-blue focus:ring-opacity-20 transition-colors duration-200 bg-blue-50/20 focus:bg-white"></textarea>
            </div>

            <!-- INPUT FOTO BARU -->
            <div class="bg-blue-50/30 p-4 rounded-lg border-2 border-dashed border-blue-200">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Foto Aset (Opsional, Maks. 5MB)
                </label>
                
                <!-- Area Preview Foto -->
                <div v-if="fotoPreview" class="mb-4 flex items-start">
                    <div class="relative">
                        <img :src="fotoPreview" alt="Preview Foto Aset" 
                             class="h-32 w-auto object-cover rounded-lg border border-gray-300 shadow-sm">
                        <!-- Tombol Hapus Foto Preview -->
                        <button v-if="form.foto" @click="clearFoto" type="button"
                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 shadow-sm" title="Hapus foto yang dipilih">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                    <div class="ml-4 text-sm text-gray-500" v-if="isEditMode && !form.foto">
                        <p>Foto saat ini.</p>
                    </div>
                </div>

                <!-- Aksi Pilih Sumber Foto -->
                <div class="flex flex-wrap gap-3">
                    <button
                        type="button"
                        @click="openCamera"
                        class="inline-flex items-center px-4 py-2 rounded-full bg-mahulu-blue text-white text-sm font-semibold hover:bg-mahulu-blue-dark transition-colors"
                    >
                        Buka Kamera
                    </button>
                    <button
                        type="button"
                        @click="openFilePicker"
                        class="inline-flex items-center px-4 py-2 rounded-full bg-blue-50 text-mahulu-blue text-sm font-semibold hover:bg-blue-100 transition-colors border border-blue-200"
                    >
                        Pilih dari Folder
                    </button>
                </div>

                <!-- Input file tersembunyi untuk folder -->
                <input
                    type="file"
                    ref="fileInput"
                    @change="handleFileUpload"
                    accept="image/png, image/jpeg, image/jpg, image/webp"
                    class="hidden"
                />

                <!-- Input file tersembunyi untuk kamera -->
                <input
                    type="file"
                    ref="cameraInput"
                    @change="handleFileUpload"
                    accept="image/*"
                    capture="environment"
                    class="hidden"
                />
                <p class="text-xs text-gray-400 mt-2">Format: JPG, PNG, WEBP.</p>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end space-x-3 pt-6 border-t">
                <router-link to="/aset/pencatatan" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </router-link>
                <button type="submit" :disabled="submitting" class="px-6 py-2 bg-mahulu-blue text-white rounded-md hover:bg-mahulu-blue-dark disabled:opacity-50 flex items-center transition-colors shadow-sm">
                    <svg v-if="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ submitting ? 'Menyimpan...' : 'Simpan Aset' }}
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { reactive, ref, computed, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import CascadingKodeAsset from '../../../components/CascadingKodeAsset.vue';

const router = useRouter();
const route = useRoute();
const isEditMode = computed(() => !!route.params.id);
const pageLoading = ref(false);
const submitting = ref(false);
const initialKodeAsset = ref('');
const fileInput = ref(null);
const cameraInput = ref(null);
const fotoPreview = ref(null); // Untuk menyimpan URL preview gambar

const form = reactive({
    kode_barang_base: '',
    nama: '',
    merek: '',
    tipe: '',
    kondisi: '',
    spesifikasi: '',
    jumlah: 1,
    harga: 0,
    asal_usul: '',
    ket: '',
    foto: null, // State untuk menyimpan file objek
});

onMounted(async () => {
    if (isEditMode.value) {
        pageLoading.value = true;
        try {
            const { data } = await axios.get(`/api/barangs/${route.params.id}`);
            const item = data.data;
            
            form.nama = item.nama;
            form.merek = item.merek || '';
            form.tipe = item.tipe || '';
            form.kondisi = item.kondisi || '';
            form.spesifikasi = item.spesifikasi || '';
            form.jumlah = item.jumlah;
            form.harga = parseFloat(item.harga);
            form.asal_usul = item.asal_usul;
            form.ket = item.ket;
            initialKodeAsset.value = item.kode_barang;
            
            // Jika ada foto dari database, tampilkan previewnya
            if (item.foto_url) { // Pastikan backend mengirim 'foto_url' yang lengkap
                fotoPreview.value = item.foto_url;
            }

        } catch (error) {
            console.error("Gagal memuat data aset:", error);
            alert("Gagal memuat data aset.");
            router.push('/aset/pencatatan');
        } finally {
            pageLoading.value = false;
        }
    }
});

// --- Handler Upload Foto ---
const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (!file) return;

    // Validasi Ukuran (5MB = 5 * 1024 * 1024 bytes)
    if (file.size > 5 * 1024 * 1024) {
        alert("Ukuran gambar terlalu besar! Maksimal 5MB.");
        event.target.value = ''; // Reset input file
        return;
    }

    // Validasi Tipe File (Opsional, untuk keamanan ekstra di frontend)
    if (!['image/jpeg', 'image/png', 'image/webp', 'image/jpg'].includes(file.type)) {
        alert("Format file tidak didukung. Harap unggah gambar (JPG, PNG, WEBP).");
        event.target.value = '';
        return;
    }

    form.foto = file;
    // Buat URL objek lokal untuk preview instan
    fotoPreview.value = URL.createObjectURL(file);
};

const clearFoto = () => {
    form.foto = null;
    fotoPreview.value = null;
    if (fileInput.value) {
        fileInput.value.value = ''; // Reset nilai input file HTML
    }
    if (cameraInput.value) {
        cameraInput.value.value = ''; // Reset nilai input kamera
    }
    // Jika mode edit dan ingin menghapus foto lama, kita mungkin perlu logic tambahan nanti (misal: checkbox 'hapus foto')
};

const openCamera = () => {
    cameraInput.value?.click();
};

const openFilePicker = () => {
    fileInput.value?.click();
};

// --- Submit Form dengan FormData ---
const submitForm = async () => {
    submitting.value = true;
    try {
        // Gunakan FormData untuk mengirim file
        let formData = new FormData();
        if (form.kode_barang_base) {
            formData.append('kode_barang', form.kode_barang_base);
        }
        formData.append('nama', form.nama);
        formData.append('merek', form.merek || '');
        formData.append('tipe', form.tipe || '');
        formData.append('kondisi', form.kondisi || '');
        formData.append('spesifikasi', form.spesifikasi || '');
        formData.append('jumlah', form.jumlah);
        formData.append('harga', form.harga || 0);
        formData.append('asal_usul', form.asal_usul || '');
        formData.append('ket', form.ket || '');
        
        // Append foto hanya jika user memilih file baru
        if (form.foto instanceof File) {
            formData.append('foto', form.foto);
        }

        if (isEditMode.value) {
            // PENTING: Untuk update data dengan file di Laravel,
            // kita harus gunakan method POST tapi tambahkan '_method' = 'PUT'
            formData.append('_method', 'PUT');
            await axios.post(`/api/barangs/${route.params.id}`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        } else {
            await axios.post('/api/barangs', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        }

        alert("Data aset berhasil disimpan!");
        router.push('/aset/pencatatan');
    } catch (error) {
        console.error("Error saving:", error);
        // Menampilkan pesan error validasi dari backend jika ada
        let msg = error.response?.data?.message || "Gagal menyimpan data.";
        if (error.response?.data?.errors?.foto) {
             msg = error.response.data.errors.foto[0]; // Pesan spesifik error foto
        }
        alert(msg);
    } finally {
        submitting.value = false;
    }
};
</script>