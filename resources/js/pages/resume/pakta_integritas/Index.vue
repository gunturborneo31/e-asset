<template>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">Resume Pakta Integritas</h2>
                <p class="text-sm text-gray-500 mt-1">Daftar pegawai/aparatur dan aset aktif yang sedang mereka pegang.</p>
            </div>

            <div class="relative w-full md:w-80">
                <input
                    v-model="search"
                    @input="handleSearch"
                    type="text"
                    placeholder="Cari pegawai / aset..."
                    class="w-full pl-10 pr-4 py-2 border-2 border-blue-200 bg-blue-50/30 rounded-lg focus:outline-none focus:border-mahulu-blue focus:bg-white"
                />
                <span class="absolute inset-y-0 left-0 flex items-center pl-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-mahulu-blue" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="p-4 rounded-lg bg-blue-50 border border-blue-100">
                <div class="text-xs uppercase tracking-wider text-blue-600 font-semibold">Total Pegawai</div>
                <div class="text-2xl font-bold text-blue-900 mt-1">{{ summary.total_pegawai }}</div>
            </div>
            <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-100">
                <div class="text-xs uppercase tracking-wider text-emerald-600 font-semibold">Total Aset Aktif</div>
                <div class="text-2xl font-bold text-emerald-900 mt-1">{{ summary.total_aset_aktif }}</div>
            </div>
            <div class="p-4 rounded-lg bg-amber-50 border border-amber-100">
                <div class="text-xs uppercase tracking-wider text-amber-600 font-semibold">Catatan</div>
                <div class="text-sm text-amber-900 mt-1">Format cetak 2 lembar: surat pakta + lampiran aset.</div>
            </div>
        </div>

        <div class="mb-6 p-4 rounded-lg border border-blue-100 bg-blue-50/40 flex flex-col md:flex-row md:items-center gap-3">
            <label for="tanggal-cetak" class="text-sm font-semibold text-blue-900">Tanggal Cetak Dokumen</label>
            <input
                id="tanggal-cetak"
                v-model="printDate"
                type="date"
                class="w-full md:w-64 px-3 py-2 border border-blue-200 rounded-lg bg-white focus:outline-none focus:border-mahulu-blue"
            />
            <p class="text-xs text-blue-700">Tanggal ini akan dipakai di export PDF dan Excel Pakta Integritas.</p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-blue-100 shadow-sm">
            <table class="min-w-full divide-y divide-blue-100">
                <thead class="bg-blue-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Pegawai / Aparatur</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Jumlah Aset</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">List Aset Yang Dipegang</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-mahulu-blue uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-blue-50">
                    <tr v-if="loading">
                        <td colspan="4" class="p-8 text-center text-gray-500">Memuat data resume...</td>
                    </tr>
                    <tr v-else-if="rows.length === 0">
                        <td colspan="4" class="p-8 text-center text-gray-500">Belum ada data pakta integritas aktif.</td>
                    </tr>
                    <tr v-for="row in rows" :key="row.pegawai.id" class="hover:bg-blue-50/40 align-top">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900">{{ row.pegawai.nama || '-' }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ row.pegawai.username || '-' }} | {{ row.pegawai.jabatan || 'Tanpa Jabatan' }}</div>
                            <div class="text-xs text-gray-500">{{ row.pegawai.bidang || 'Tanpa Bidang' }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ row.jumlah_aset }}</td>
                        <td class="px-6 py-4">
                            <ul class="space-y-2">
                                <li v-for="aset in row.aset" :key="aset.peminjaman_id" class="text-sm text-gray-700 border border-gray-100 rounded-md px-3 py-2 bg-gray-50">
                                    <div class="font-medium text-gray-900">{{ aset.nama || '-' }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Kode: {{ aset.kode_barang || '-' }} | Merek: {{ aset.merek || '-' }} | Tipe: {{ aset.tipe || '-' }}</div>
                                    <div class="text-xs mt-1" :class="aset.pakta_uploaded ? 'text-green-700' : 'text-orange-700'">
                                        Pakta: {{ aset.pakta_uploaded ? 'Sudah Upload' : 'Belum Upload' }}
                                    </div>
                                    <a
                                        v-if="aset.pakta_uploaded && aset.pakta_url"
                                        :href="aset.pakta_url"
                                        target="_blank"
                                        class="inline-block mt-2 text-xs font-semibold text-sky-700 hover:text-sky-800"
                                    >
                                        Lihat File Upload
                                    </a>
                                    <button
                                        type="button"
                                        @click="openAsetDetailModal(aset)"
                                        class="inline-block mt-2 ml-2 text-xs font-semibold text-indigo-700 hover:text-indigo-800"
                                    >
                                        Detail Barang
                                    </button>
                                </li>
                            </ul>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex flex-col md:flex-row justify-end gap-2">
                                <button
                                    @click="downloadPaktaExcel(row)"
                                    class="px-4 py-2 bg-mahulu-blue text-white rounded-lg hover:bg-mahulu-blue-dark text-sm font-medium"
                                >
                                    Download Excel
                                </button>
                                <button
                                    @click="downloadPaktaPdf(row)"
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium"
                                >
                                    Download PDF
                                </button>
                            </div>
                            <div class="flex justify-end mt-2">
                                <button
                                    @click="openReuploadModal(row)"
                                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium"
                                >
                                    Upload Scan TTD
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div
            v-if="showReuploadModal"
            class="fixed inset-0 z-50 overflow-y-auto"
            @click="closeReuploadModal"
        >
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6" @click.stop>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Upload Ulang Scan Pakta Integritas</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Pegawai: <span class="font-semibold">{{ selectedRow?.pegawai?.nama || '-' }}</span>
                    </p>

                    <form @submit.prevent="submitReuploadPakta">
                        <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                            <div
                                v-for="(entry, index) in formReupload.entries"
                                :key="entry.key"
                                class="border border-gray-200 rounded-lg p-3"
                            >
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                                    <div class="md:col-span-5">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Aset</label>
                                        <select
                                            v-model="entry.peminjaman_id"
                                            required
                                            class="w-full border border-gray-300 rounded-md shadow-sm focus:border-mahulu-blue focus:ring-mahulu-blue text-sm"
                                        >
                                            <option value="" disabled>Pilih aset</option>
                                            <option
                                                v-for="aset in selectedRow?.aset || []"
                                                :key="aset.peminjaman_id"
                                                :value="aset.peminjaman_id"
                                            >
                                                {{ aset.nama || '-' }} ({{ aset.kode_barang || '-' }})
                                            </option>
                                        </select>
                                    </div>

                                    <div class="md:col-span-4">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">File Scan</label>
                                        <input
                                            type="file"
                                            required
                                            accept=".pdf,.jpg,.jpeg,.png"
                                            @change="handleReuploadFile(index, $event)"
                                            class="block w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-mahulu-blue hover:file:bg-blue-100"
                                        />
                                    </div>

                                    <div class="md:col-span-3 flex gap-2 md:justify-end">
                                        <a
                                            v-if="getAsetById(entry.peminjaman_id)?.pakta_url"
                                            :href="getAsetById(entry.peminjaman_id)?.pakta_url"
                                            target="_blank"
                                            class="px-2 py-2 bg-sky-100 text-sky-700 rounded-md hover:bg-sky-200 text-xs font-semibold"
                                        >
                                            Lihat File
                                        </a>
                                        <button
                                            v-if="formReupload.entries.length > 1"
                                            type="button"
                                            @click="removeReuploadEntry(index)"
                                            class="px-2 py-2 bg-red-100 text-red-700 rounded-md hover:bg-red-200 text-xs font-semibold"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button
                                type="button"
                                @click="addReuploadEntry"
                                class="px-3 py-2 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 text-sm font-medium"
                            >
                                + Tambah File
                            </button>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <button
                                type="button"
                                @click="closeReuploadModal"
                                class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="!isReuploadFormValid || reuploadLoading"
                                class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 disabled:opacity-50 disabled:bg-gray-400"
                            >
                                {{ reuploadLoading ? 'Mengunggah...' : 'Upload Ulang' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div
            v-if="showAsetDetailModal"
            class="fixed inset-0 z-50 overflow-y-auto"
            @click="closeAsetDetailModal"
        >
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full p-6" @click.stop>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Detail Barang</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2 space-y-2 text-sm">
                            <div><span class="font-semibold text-gray-800">Nama:</span> {{ selectedAset?.nama || '-' }}</div>
                            <div><span class="font-semibold text-gray-800">Kode Barang:</span> {{ selectedAset?.kode_barang || '-' }}</div>
                            <div><span class="font-semibold text-gray-800">Merek:</span> {{ selectedAset?.merek || '-' }}</div>
                            <div><span class="font-semibold text-gray-800">Tipe:</span> {{ selectedAset?.tipe || '-' }}</div>
                            <div><span class="font-semibold text-gray-800">Kondisi:</span> {{ selectedAset?.kondisi || '-' }}</div>
                            <div><span class="font-semibold text-gray-800">Spesifikasi:</span> {{ selectedAset?.spesifikasi || '-' }}</div>
                            <div><span class="font-semibold text-gray-800">Keterangan:</span> {{ selectedAset?.keterangan || '-' }}</div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-3 bg-gray-50">
                            <p class="text-xs font-semibold text-gray-700 mb-2">QR Code</p>
                            <img
                                v-if="selectedAset?.qr_url"
                                :src="selectedAset.qr_url"
                                alt="QR Code Barang"
                                class="w-full h-auto rounded border border-gray-200 bg-white"
                            />
                            <p v-else class="text-xs text-gray-500 italic">QR belum tersedia.</p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button
                            type="button"
                            @click="goToEditBarang"
                            :disabled="!selectedAset?.barang_id"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50 disabled:bg-gray-400"
                        >
                            Edit Barang
                        </button>
                        <button
                            type="button"
                            @click="closeAsetDetailModal"
                            class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import axios from 'axios';
import { debounce } from 'lodash';

const loading = ref(false);
const search = ref('');
const rows = ref([]);
const summary = ref({ total_pegawai: 0, total_aset_aktif: 0 });
const printDate = ref(new Date().toISOString().split('T')[0]);
const showReuploadModal = ref(false);
const reuploadLoading = ref(false);
const selectedRow = ref(null);
const showAsetDetailModal = ref(false);
const selectedAset = ref(null);
const formReupload = ref({
    entries: [],
});
let reuploadEntryKey = 0;

const fetchData = async () => {
    loading.value = true;
    try {
        const { data } = await axios.get('/api/resume/pakta-integritas', {
            params: { q: search.value || undefined }
        });
        rows.value = data.data || [];
        summary.value = {
            total_pegawai: data.total_pegawai || 0,
            total_aset_aktif: data.total_aset_aktif || 0,
        };
    } catch (error) {
        console.error(error);
        alert('Gagal memuat resume pakta integritas.');
    } finally {
        loading.value = false;
    }
};

const handleSearch = debounce(() => {
    fetchData();
}, 350);

const extractFilename = (headers, fallbackName) => {
    const contentDisposition = headers?.['content-disposition'] || headers?.['Content-Disposition'];
    if (!contentDisposition) return fallbackName;

    const utf8Match = contentDisposition.match(/filename\*=UTF-8''([^;]+)/i);
    if (utf8Match?.[1]) {
        return decodeURIComponent(utf8Match[1]);
    }

    const asciiMatch = contentDisposition.match(/filename="?([^\"]+)"?/i);
    return asciiMatch?.[1] || fallbackName;
};

const openExportTab = async (url, label, mimeType, fallbackName) => {
    const exportWindow = window.open('', '_blank');
    if (!exportWindow) {
        alert(`Popup diblokir browser. Izinkan pop-up untuk membuka ${label}.`);
        return;
    }

    exportWindow.document.write('<p style="font-family: Arial, sans-serif; padding: 16px;">Menyiapkan dokumen...</p>');

    try {
        const response = await axios.get(url, {
            responseType: 'blob',
            params: {
                tanggal_cetak: printDate.value || undefined,
            },
        });
        const blob = new Blob([response.data], { type: mimeType });
        const objectUrl = window.URL.createObjectURL(blob);
        const filename = extractFilename(response.headers, fallbackName);

        exportWindow.location.href = objectUrl;

        if (mimeType !== 'application/pdf') {
            const link = exportWindow.document.createElement('a');
            link.href = objectUrl;
            link.download = filename;
            exportWindow.document.body.appendChild(link);
            link.click();
        }

        setTimeout(() => {
            window.URL.revokeObjectURL(objectUrl);
        }, 60000);
    } catch (error) {
        console.error(error);
        exportWindow.document.body.innerHTML = '<p style="font-family: Arial, sans-serif; padding: 16px; color: #b91c1c;">Gagal memuat dokumen. Silakan login ulang lalu coba lagi.</p>';
    }
};

const downloadPaktaExcel = async (row) => {
    await openExportTab(
        `/api/resume/pakta-integritas/${row.pegawai.id}/excel`,
        'file Excel Pakta Integritas',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'pakta-integritas.xlsx'
    );
};

const downloadPaktaPdf = async (row) => {
    await openExportTab(
        `/api/resume/pakta-integritas/${row.pegawai.id}/pdf`,
        'file PDF Pakta Integritas',
        'application/pdf',
        'pakta-integritas.pdf'
    );
};

const openReuploadModal = (row) => {
    selectedRow.value = row;
    formReupload.value = { entries: [] };
    addReuploadEntry(row?.aset?.[0]?.peminjaman_id || '');
    showReuploadModal.value = true;
};

const openAsetDetailModal = (aset) => {
    selectedAset.value = aset;
    showAsetDetailModal.value = true;
};

const closeAsetDetailModal = () => {
    showAsetDetailModal.value = false;
    selectedAset.value = null;
};

const goToEditBarang = () => {
    if (!selectedAset.value?.barang_id) {
        alert('ID barang tidak ditemukan.');
        return;
    }

    window.location.href = `/aset/pencatatan/${selectedAset.value.barang_id}/edit`;
};

const closeReuploadModal = () => {
    showReuploadModal.value = false;
    selectedRow.value = null;
    formReupload.value = { entries: [] };
};

const addReuploadEntry = (defaultPeminjamanId = '') => {
    formReupload.value.entries.push({
        key: ++reuploadEntryKey,
        peminjaman_id: defaultPeminjamanId,
        file: null,
    });
};

const removeReuploadEntry = (index) => {
    formReupload.value.entries.splice(index, 1);
};

const handleReuploadFile = (index, event) => {
    const file = event.target.files?.[0] || null;
    if (formReupload.value.entries[index]) {
        formReupload.value.entries[index].file = file;
    }
};

const getAsetById = (peminjamanId) => {
    if (!peminjamanId || !selectedRow.value?.aset?.length) {
        return null;
    }

    return selectedRow.value.aset.find((aset) => aset.peminjaman_id === peminjamanId) || null;
};

const isReuploadFormValid = computed(() => {
    const entries = formReupload.value.entries || [];
    if (!entries.length) return false;

    const usedIds = new Set();
    return entries.every((entry) => {
        if (!entry.peminjaman_id || !entry.file) {
            return false;
        }
        if (usedIds.has(entry.peminjaman_id)) {
            return false;
        }
        usedIds.add(entry.peminjaman_id);
        return true;
    });
});

const submitReuploadPakta = async () => {
    if (!isReuploadFormValid.value) {
        alert('Lengkapi semua aset dan file, serta pastikan tidak ada aset yang dipilih lebih dari satu kali.');
        return;
    }

    reuploadLoading.value = true;
    try {
        const uploadJobs = formReupload.value.entries.map(async (entry) => {
            const payload = new FormData();
            payload.append('pakta_file', entry.file);
            await axios.post(`/api/pemanfaatan/${entry.peminjaman_id}/upload-pakta`, payload);
        });

        await Promise.all(uploadJobs);
        alert('Semua file scan pakta integritas berhasil diupload ulang.');
        closeReuploadModal();
        fetchData();
    } catch (error) {
        console.error(error);
        alert(error.response?.data?.message || 'Gagal upload ulang scan pakta integritas.');
    } finally {
        reuploadLoading.value = false;
    }
};

fetchData();
</script>
