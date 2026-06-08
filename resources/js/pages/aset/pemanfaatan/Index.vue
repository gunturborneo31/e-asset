<template>
    <div class="bg-white p-6 rounded-lg shadow-md">
        
        <!-- =================================================== -->
        <!-- TAMPILAN ADMIN (Superadmin & Admin Bidang)          -->
        <!-- =================================================== -->
        <div v-if="authStore.isAdminOrSuper">
            <!-- Header Admin -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4 md:mb-0">Pemanfaatan Aset</h2>
                <div class="flex space-x-2 w-full md:w-auto">
                     <div class="relative w-full md:w-64">
                        <input v-model="search" @input="handleSearch" type="text" placeholder="Cari Barang..."
                            class="w-full pl-10 pr-4 py-2 border-2 border-blue-200 bg-blue-50/30 rounded-lg focus:outline-none focus:border-mahulu-blue focus:bg-white" />
                        <span class="absolute inset-y-0 left-0 flex items-center pl-2">
                           <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-mahulu-blue" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /></svg>
                        </span>
                    </div>
                    <button @click="openDisposisiModal()" class="bg-mahulu-blue hover:bg-mahulu-blue-dark text-white px-4 py-2 rounded-lg flex items-center shadow-md hover:shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                        Tambah Disposisi
                    </button>
                </div>
            </div>

            <!-- Tabel Admin -->
            <div class="overflow-x-auto rounded-xl border border-blue-100 shadow-sm">
                <table class="min-w-full divide-y divide-blue-100">
                    <thead class="bg-blue-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Aset</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Penerima Manfaat</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">QR Code</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Pakta Integritas</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-mahulu-blue uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-blue-50">
                        <tr v-if="loading"><td colspan="6" class="p-8 text-center text-gray-500">Memuat data...</td></tr>
                        <tr v-else-if="items.length === 0"><td colspan="6" class="p-8 text-center text-gray-500">Belum ada data pemanfaatan aset.</td></tr>
                        
                        <!-- TAMBAHKAN CLASS :class untuk item dikembalikan -->
                        <tr v-for="item in items" :key="item.id" class="transition-colors" 
                            :class="{ 'hover:bg-blue-50/50': item.status !== 'dikembalikan', 'bg-gray-50 opacity-60': item.status === 'dikembalikan' }">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ item.barang?.nama }}</div>
                                <div class="text-sm text-gray-500 font-mono">{{ item.barang?.kode_barang }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ item.pegawai?.nama }}</div>
                                <div class="text-sm text-gray-500">oleh: {{ item.disposisi_oleh?.nama }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <button v-if="item.qr_url" @click="showQrModal(item)" class="text-gray-600 hover:text-mahulu-blue bg-gray-100 hover:bg-blue-100 p-2 rounded-lg" title="Lihat QR Code">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                                </button>
                                <span v-else class="text-xs text-gray-400 italic">Belum ada</span>
                            </td>
                            <td class="px-6 py-4">
                                <a v-if="item.pakta_url" :href="item.pakta_url" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    Lihat File
                                </a>
                                <span v-else class="text-sm text-gray-400 italic">Belum di-upload</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full" :class="getStatusClass(item)">
                                    {{ getStatusText(item) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    
                                    <!-- Tombol Setujui/Tolak (Hanya jika status 'Proses') -->
                                    <template v-if="item.status === 'pending' && item.foto">
                                        <button @click="approvePeminjaman(item.id)" class="p-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200" title="Setujui Pakta Integritas">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                                        </button>
                                        <button @click="openRejectModal(item, 'upload-ulang')" class="p-2 bg-orange-100 text-orange-700 rounded-lg hover:bg-orange-200" title="Minta Upload Ulang">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m-15.357-2a8.001 8.001 0 0015.357 2m0 0H15" /></svg>
                                        </button>
                                    </template>

                                    <!-- Tombol Edit/Batal (Hanya jika status 'Waiting') -->
                                    <template v-if="item.status === 'pending' && !item.foto && !item.notes">
                                        <button @click="openEditWaitingModal(item)" class="p-2 bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200" title="Ubah Disposisi Waiting">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </button>
                                        <button @click="cancelWaiting(item.id)" class="p-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200" title="Batalkan Disposisi Waiting">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </template>
                                    
                                    <!-- TOMBOL TARIK ASET (Hanya jika 'Disetujui') -->
                                    <template v-if="item.status === 'disetujui'">
                                        <button @click="tarikAset(item.id)" class="p-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200" title="Tarik/Kembalikan Aset">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m-15.357-2a8.001 8.001 0 0015.357 2m0 0H15" />
                                            </svg>
                                        </button>
                                    </template>
                                    
                                    <!-- Tombol History (Selalu Tampil) - UBAH PARAMETER KE item.id -->
                                    <button @click="openHistoryModal(item.id, item.barang.nama)"
                                            class="p-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200" title="Lihat Riwayat Pemanfaatan">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- =================================================== -->
        <!-- TAMPILAN USER BIASA (Pegawai)                       -->
        <!-- =================================================== -->
        <div v-else-if="authStore.isPegawai">
             <h2 class="text-2xl font-semibold text-gray-800 mb-6">Aset yang Saya Manfaatkan</h2>
            <div class="overflow-x-auto rounded-xl border border-blue-100 shadow-sm">
                <table class="min-w-full divide-y divide-blue-100">
                    <thead class="bg-blue-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Aset</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">QR Code</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Pakta Integritas</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Upload Pakta</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-mahulu-blue uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-blue-50">
                        <tr v-if="loading"><td colspan="5" class="p-8 text-center text-gray-500">Memuat data...</td></tr>
                        <tr v-else-if="items.length === 0"><td colspan="5" class="p-8 text-center text-gray-500">Anda belum menerima disposisi aset apapun.</td></tr>

                        <!-- Tampilan Aset Dikembalikan untuk User -->
                        <tr v-for="item in items" :key="item.id" class="transition-colors"
                            :class="{ 'hover:bg-blue-50/50': item.status !== 'dikembalikan', 'bg-gray-50 opacity-60': item.status === 'dikembalikan' }">
                             <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ item.barang?.nama }}</div>
                                <div class="text-sm text-gray-500 font-mono">{{ item.barang?.kode_barang }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <!-- QR Hanya tampil jika disetujui atau sudah dikembalikan -->
                                <button v-if="(item.status === 'disetujui' || item.status === 'dikembalikan') && item.qr_url" @click="showQrModal(item)" class="text-gray-600 hover:text-mahulu-blue bg-gray-100 hover:bg-blue-100 p-2 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                                </button>
                                <span v-else class="text-xs text-gray-400 italic">N/A</span>
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="/templates/pakta-integritas-template.pdf" download class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium hover:bg-blue-200">Download</a>
                                <button @click="printTemplate()" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium hover:bg-gray-200">Print</button>
                            </td>
                            <td class="px-6 py-4">
                                <button @click="openUploadModal(item)" 
                                        v-if="item.status === 'pending' && !item.foto"
                                        class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium shadow-sm hover:bg-green-700 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                    Upload Ulang
                                </button>
                                <a v-if="item.pakta_url" :href="item.pakta_url" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                    File Terkirim
                                </a>
                            </td>
                             <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full" :class="getStatusClass(item)">
                                    {{ getStatusText(item) }}
                                </span>
                                <div v-if="item.notes && item.status === 'pending' && !item.foto" 
                                     class="mt-2 p-2 bg-orange-50 border border-orange-200 rounded-lg text-xs text-orange-700 flex items-start space-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 3.03-1.742 3.03H4.42c-1.53 0-2.493-1.696-1.742-3.03l5.58-9.92zM10 13a1 1 0 110-2 1 1 0 010 2zm-1-8a1 1 0 00-1 1v3a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                    <span class="italic"><strong class="font-semibold">Catatan Admin:</strong> {{ item.notes }}</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ... (Semua 5 Modal: Disposisi, Upload, QR, Reject) ... -->
        
        <!-- MODAL 1: Tambah Disposisi -->
        <div v-if="showDisposisiModal" class="fixed inset-0 z-50 overflow-y-auto" @click="closeDisposisiModal"><div class="flex items-center justify-center min-h-screen p-4"><div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6" @click.stop>
            <h3 class="text-lg font-medium text-gray-900 mb-4">Disposisi Aset Baru</h3>
            <form @submit.prevent="submitDisposisi"><div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Pilih Pegawai (Penerima)</label><Multiselect v-model="formDisposisi.pegawai_id" :options="pegawaiOptions" placeholder="Cari Pegawai..." :searchable="true" class="multiselect-mahulu"/></div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Aset (Tersedia)</label>
                    <Multiselect
                        v-model="formDisposisi.barang_ids"
                        mode="tags"
                        :close-on-select="false"
                        :clear-on-select="false"
                        :options="barangOptions"
                        :loading="loadingBarangOptions"
                        placeholder="Pilih satu atau beberapa aset..."
                        :searchable="true"
                        @search-change="handleBarangSearch"
                        class="multiselect-mahulu"
                    />
                    <p class="text-xs text-gray-500 mt-1">Aset yang masih didisposisikan tidak bisa dipilih sampai dikembalikan.</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Tgl Menyerahkan (Opsional)</label><input type="date" v-model="formDisposisi.tgl_pinjam" class="w-full border-gray-300 rounded-md shadow-sm focus:border-mahulu-blue focus:ring-mahulu-blue"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Tgl Pengembalian (Opsional)</label><input type="date" v-model="formDisposisi.tgl_kembali" class="w-full border-gray-300 rounded-md shadow-sm focus:border-mahulu-blue focus:ring-mahulu-blue"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Awal Disposisi</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-sm text-gray-700">
                            <input v-model="formDisposisi.approval_mode" type="radio" value="pending" class="text-mahulu-blue focus:ring-mahulu-blue" />
                            Menunggu Pakta Integritas (Waiting)
                        </label>
                        <label class="flex items-center gap-2 text-sm text-gray-700">
                            <input v-model="formDisposisi.approval_mode" type="radio" value="approved" class="text-mahulu-blue focus:ring-mahulu-blue"  />
                            Langsung Disetujui
                        </label>
                    </div>
                </div>
            </div><div class="mt-6 flex justify-end space-x-3"><button type="button" @click="closeDisposisiModal" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</button><button type="submit" :disabled="loadingModal" class="px-4 py-2 bg-mahulu-blue text-white rounded-md hover:bg-mahulu-blue-dark disabled:opacity-50">{{ loadingModal ? 'Menyimpan...' : 'Simpan Disposisi' }}</button></div></form>
        </div></div></div>
        
        <!-- MODAL 2: Upload Pakta -->
        <div v-if="showUploadModal" class="fixed inset-0 z-50 overflow-y-auto" @click="closeUploadModal"><div class="flex items-center justify-center min-h-screen p-4"><div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6" @click.stop>
            <h3 class="text-lg font-medium text-gray-900 mb-1">Upload Pakta Integritas</h3><p class="text-sm text-gray-500 mb-4">Untuk Aset: <span class="font-semibold">{{ selectedItem?.barang?.nama }}</span></p>
            <form @submit.prevent="submitUploadPakta"><div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Pilih File (PDF, JPG, PNG - Maks 5MB)</label><input type="file" @change="handleFileUpload" required accept=".pdf,.png,.jpg,.jpeg" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-mahulu-blue hover:file:bg-blue-100"/></div>
                <div class="relative flex items-start"><div class="flex items-center h-5"><input id="agreement" v-model="formUpload.agreement" type="checkbox" class="h-4 w-4 text-mahulu-blue border-gray-300 rounded focus:ring-mahulu-blue"></div><div class="ml-3 text-sm"><label for="agreement" class="font-medium text-gray-700">Saya menyetujui</label><p class="text-gray-500">Bahwa file yang saya unggah adalah Pakta Integritas yang sudah ditandatangani dan benar.</p></div></div>
            </div><div class="mt-6 flex justify-end space-x-3"><button type="button" @click="closeUploadModal" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</button><button type="submit" :disabled="!formUpload.file || !formUpload.agreement || loadingModal" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 disabled:opacity-50 disabled:bg-gray-400">{{ loadingModal ? 'Mengunggah...' : 'Unggah dan Ajukan' }}</button></div></form>
        </div></div></div>

        <!-- MODAL 3: History Aset (DIUBAH) -->
         <div v-if="showHistoryModal" class="fixed inset-0 z-50 overflow-y-auto" @click="closeHistoryModal">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full p-6" @click.stop>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Log Aktivitas Pemanfaatan</h3>
                    <p class="text-sm text-gray-500 mb-4">Aset: <span class="font-semibold">{{ selectedItem?.barang?.nama }}</span></p>
                    
                    <div v-if="loadingModal" class="text-center p-8">Memuat riwayat...</div>
                    
                    <!-- Tampilan Log Baru -->
                    <div v-else-if="historyItems.length > 0" class="max-h-80 overflow-y-auto space-y-4 border-t border-b py-4">
                        <div v-for="log in historyItems" :key="log.id" class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <span class="flex items-center justify-center h-8 w-8 rounded-full" 
                                      :class="getLogIconClass(log.action)">
                                    <svg v-if="log.action === 'DISPOSISI'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                    <svg v-if="log.action === 'UPLOAD_PAKTA'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                    <svg v-if="log.action === 'TOLAK'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                                    <svg v-if="log.action === 'SETUJU'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <svg v-if="log.action === 'TARIK'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m-15.357-2a8.001 8.001 0 0015.357 2m0 0H15" /></svg>
                                </span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ getLogTitle(log.action) }}
                                    <span class="text-xs text-gray-500 font-normal ml-1">oleh {{ log.user?.nama || 'Sistem' }}</span>
                                </p>
                                <p class="text-sm text-gray-600 italic">"{{ log.notes }}"</p>
                                <p class="text-xs text-gray-400 mt-1">{{ formatTimestamp(log.created_at) }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div v-else class="text-center p-8 text-gray-500">Log aktivitas belum tersedia.</div>
                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="closeHistoryModal" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL 4: Lihat QR Code -->
        <div v-if="qrModal.show" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70 p-4 backdrop-blur-sm" @click="closeQrModal"><div class="bg-white p-6 rounded-2xl shadow-2xl max-w-sm w-full text-center relative" @click.stop>
            <button class="absolute top-3 right-3 text-gray-400 hover:text-gray-600" @click="closeQrModal"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
            <h3 class="text-lg font-bold text-gray-800 mb-1">{{ qrModal.nama }}</h3><p class="text-sm text-mahulu-blue font-mono mb-4 bg-blue-50 inline-block px-2 rounded">{{ qrModal.kode }}</p>
            <div class="bg-white p-2 border-2 border-dashed border-gray-200 rounded-xl inline-block mb-4"><img :src="qrModal.url" alt="QR Code" class="w-48 h-48 mx-auto"></div>
            <div class="flex justify-center space-x-3"><a :href="qrModal.url" :download="`qr-${qrModal.kode}.svg`" class="flex items-center px-4 py-2 bg-mahulu-blue text-white rounded-lg hover:bg-mahulu-blue-dark text-sm font-medium"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>Download</a></div>
        </div></div>
        
        <!-- MODAL 5: Tolak / Minta Upload Ulang -->
         <div v-if="showRejectModal.show" class="fixed inset-0 z-50 overflow-y-auto" @click="closeRejectModal"><div class="flex items-center justify-center min-h-screen p-4"><div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6" @click.stop>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Permintaan Upload Ulang Pakta</h3><p class="text-sm text-gray-500 mb-4">Aset: <span class="font-semibold">{{ selectedItem?.barang?.nama }}</span></p>
            <form @submit.prevent="submitRejectPakta"><div class="space-y-4">
                <div><label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan / Catatan untuk User <span class="text-red-500">*</span></label><textarea id="notes" v-model="formReject.notes" rows="4" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring-orange-500" placeholder="Contoh: Tanda tangan tidak jelas, mohon scan ulang."></textarea></div>
            </div><div class="mt-6 flex justify-end space-x-3"><button type="button" @click="closeRejectModal" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</button><button type="submit" :disabled="loadingModal" class="px-4 py-2 rounded-md text-white transition-colors disabled:opacity-50" :class="showRejectModal.type === 'tolak' ? 'bg-red-600 hover:bg-red-700' : 'bg-orange-500 hover:bg-orange-600'">{{ loadingModal ? 'Menyimpan...' : 'Kirim Catatan' }}</button></div></form>
        </div></div></div>

        <!-- MODAL 6: Edit Disposisi Waiting -->
        <div v-if="showEditWaitingModal" class="fixed inset-0 z-50 overflow-y-auto" @click="closeEditWaitingModal">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6" @click.stop>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Ubah Disposisi Waiting</h3>
                    <p class="text-sm text-gray-500 mb-4">Aset: <span class="font-semibold">{{ selectedItem?.barang?.nama }}</span></p>
                    <form @submit.prevent="submitEditWaiting">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Pegawai (Penerima)</label>
                                <Multiselect v-model="formEditWaiting.pegawai_id" :options="pegawaiOptions" placeholder="Cari Pegawai..." :searchable="true" class="multiselect-mahulu"/>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div><label class="block text-sm font-medium text-gray-700 mb-1">Tgl Menyerahkan (Opsional)</label><input type="date" v-model="formEditWaiting.tgl_pinjam" class="w-full border-gray-300 rounded-md shadow-sm focus:border-mahulu-blue focus:ring-mahulu-blue"></div>
                                <div><label class="block text-sm font-medium text-gray-700 mb-1">Tgl Pengembalian (Opsional)</label><input type="date" v-model="formEditWaiting.tgl_kembali" class="w-full border-gray-300 rounded-md shadow-sm focus:border-mahulu-blue focus:ring-mahulu-blue"></div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" @click="closeEditWaitingModal" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</button>
                            <button type="submit" :disabled="loadingModal" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50">{{ loadingModal ? 'Menyimpan...' : 'Simpan Perubahan' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';
import { useAuthStore } from '@/stores/auth';
import Multiselect from '@vueform/multiselect';
import '@vueform/multiselect/themes/default.css'; 
import { debounce } from 'lodash';

// --- STATE ---
const authStore = useAuthStore();
const items = ref([]);
const loading = ref(false);
const search = ref('');
const loadingModal = ref(false);
const selectedItem = ref(null); 
const historyItems = ref([]);

// Modal 1: Disposisi (Admin)
const showDisposisiModal = ref(false);
const pegawaiOptions = ref([]);
const barangOptions = ref([]);
const loadingBarangOptions = ref(false);
const formDisposisi = reactive({ pegawai_id: null, barang_ids: [], tgl_pinjam: null, tgl_kembali: null, approval_mode: 'approved' });

// Modal 2: Upload (User)
const showUploadModal = ref(false);
const formUpload = reactive({ file: null, agreement: false });

// Modal 3: History (Admin)
const showHistoryModal = ref(false);

// Modal 4: QR Code
const qrModal = reactive({ show: false, url: '', nama: '', kode: '' });

// Modal 5: Reject/Re-upload
const showRejectModal = reactive({ show: false, type: 'upload-ulang' }); 
const formReject = reactive({ notes: '' });

// Modal 6: Edit waiting
const showEditWaitingModal = ref(false);
const formEditWaiting = reactive({ pegawai_id: null, tgl_pinjam: null, tgl_kembali: null });

// --- METHODS ---

// Helper Status
const getStatusText = (item) => {
    if (item.status === 'dikembalikan') return 'Selesai (Dikembalikan)'; // BARU
    if (item.status === 'disetujui') return 'Disetujui';
    if (item.status === 'pending' && item.foto) return 'Proses';
    if (item.status === 'pending' && !item.foto && item.notes) return 'Upload Ulang';
    if (item.status === 'pending' && !item.foto) return 'Waiting';
    return item.status;
};
const getStatusClass = (item) => {
    if (item.status === 'dikembalikan') return 'bg-gray-100 text-gray-700'; // BARU
    if (item.status === 'disetujui') return 'bg-green-100 text-green-800';
    if (item.status === 'pending' && item.foto) return 'bg-yellow-100 text-yellow-800';
    if (item.status === 'pending' && !item.foto && item.notes) return 'bg-orange-100 text-orange-800';
    if (item.status === 'pending' && !item.foto) return 'bg-red-100 text-red-800';
    return 'bg-gray-100 text-gray-800';
};
// Helper Inisial
const getInitials = (name) => {
    if (!name) return '??';
    return name.match(/(^\S\S?|\b\S)?/g).join("").match(/(^\S|\S$)?/g).join("").toUpperCase();
}
// Helper Print
const printTemplate = () => { window.open('/templates/pakta-integritas-template.pdf', '_blank'); };
// Helper Format Waktu (BARU)
const formatTimestamp = (ts) => {
    if (!ts) return '';
    return new Date(ts).toLocaleString('id-ID', {
        day: '2-digit', month: 'long', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
};
// Helper Log (BARU)
const getLogTitle = (action) => {
    const titles = {
        'DISPOSISI': 'Aset Didisposisikan',
        'EDIT_WAITING': 'Disposisi Waiting Diubah',
        'BATAL': 'Disposisi Waiting Dibatalkan',
        'UPLOAD_PAKTA': 'Pakta Diunggah',
        'TOLAK': 'Pakta Ditolak',
        'SETUJU': 'Pakta Disetujui',
        'TARIK': 'Aset Ditarik/Dikembalikan'
    };
    return titles[action] || action;
};
const getLogIconClass = (action) => {
    const classes = {
        'DISPOSISI': 'bg-blue-100',
        'EDIT_WAITING': 'bg-indigo-100',
        'BATAL': 'bg-red-100',
        'UPLOAD_PAKTA': 'bg-purple-100',
        'TOLAK': 'bg-red-100',
        'SETUJU': 'bg-green-100',
        'TARIK': 'bg-gray-100'
    };
    return classes[action] || 'bg-gray-100';
};

// Fetch Data Utama (Index)
const fetchData = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/pemanfaatan', { params: { q: search.value } });
        items.value = response.data.data;
    } catch (error) { console.error(error); } 
    finally { loading.value = false; }
};
const handleSearch = debounce(() => fetchData(), 300);

const fetchBarangOptions = async (keyword = '') => {
    loadingBarangOptions.value = true;
    try {
        const { data } = await axios.get('/api/list/barang-tersedia', {
            params: { q: keyword || undefined }
        });
        barangOptions.value = data;
    } catch (error) {
        console.error('Gagal memuat daftar aset tersedia:', error);
    } finally {
        loadingBarangOptions.value = false;
    }
};

const handleBarangSearch = debounce((query) => {
    fetchBarangOptions(query);
}, 250);

// --- Logic Modal 1: Disposisi (Admin) ---
// (Tidak ada perubahan di sini)
const openDisposisiModal = async () => {
    loadingModal.value = true; showDisposisiModal.value = true;
    try {
        const resPegawai = await axios.get('/api/list/pegawai');
        pegawaiOptions.value = resPegawai.data;
        await fetchBarangOptions('');
    } catch (error) { alert("Gagal memuat data form."); } 
    finally { loadingModal.value = false; }
};
const closeDisposisiModal = () => {
    showDisposisiModal.value = false;
    Object.assign(formDisposisi, { pegawai_id: null, barang_ids: [], tgl_pinjam: null, tgl_kembali: null, approval_mode: 'pending' });
};
const submitDisposisi = async () => {
    if (!formDisposisi.pegawai_id) {
        alert('Pilih pegawai penerima terlebih dahulu.');
        return;
    }
    if (!formDisposisi.barang_ids.length) {
        alert('Pilih minimal satu aset untuk didisposisikan.');
        return;
    }

    loadingModal.value = true;
    try {
        const payload = {
            pegawai_id: formDisposisi.pegawai_id,
            barang_ids: formDisposisi.barang_ids,
            tgl_pinjam: formDisposisi.tgl_pinjam,
            tgl_kembali: formDisposisi.tgl_kembali,
            auto_approve: formDisposisi.approval_mode === 'approved',
        };

        const { data } = await axios.post('/api/pemanfaatan', payload);
        alert(data?.message || 'Aset berhasil didisposisikan.');
        closeDisposisiModal(); fetchData(); 
    } catch (error) { alert(error.response?.data?.message || "Gagal menyimpan."); } 
    finally { loadingModal.value = false; }
};

// --- Logic Modal 6: Edit waiting (Admin) ---
const openEditWaitingModal = async (item) => {
    selectedItem.value = item;
    if (!pegawaiOptions.value.length) {
        try {
            const resPegawai = await axios.get('/api/list/pegawai');
            pegawaiOptions.value = resPegawai.data;
        } catch (error) {
            alert('Gagal memuat daftar pegawai.');
            return;
        }
    }

    formEditWaiting.pegawai_id = item.pegawai_id;
    formEditWaiting.tgl_pinjam = item.tgl_pinjam;
    formEditWaiting.tgl_kembali = item.tgl_kembali;
    showEditWaitingModal.value = true;
};

const closeEditWaitingModal = () => {
    showEditWaitingModal.value = false;
    selectedItem.value = null;
    Object.assign(formEditWaiting, { pegawai_id: null, tgl_pinjam: null, tgl_kembali: null });
};

const submitEditWaiting = async () => {
    if (!selectedItem.value?.id) return;
    if (!formEditWaiting.pegawai_id) {
        alert('Pilih pegawai penerima.');
        return;
    }

    loadingModal.value = true;
    try {
        await axios.put(`/api/pemanfaatan/${selectedItem.value.id}/waiting`, {
            pegawai_id: formEditWaiting.pegawai_id,
            tgl_pinjam: formEditWaiting.tgl_pinjam,
            tgl_kembali: formEditWaiting.tgl_kembali,
        });
        alert('Data disposisi waiting berhasil diperbarui.');
        closeEditWaitingModal();
        fetchData();
    } catch (error) {
        alert(error.response?.data?.message || 'Gagal memperbarui disposisi waiting.');
    } finally {
        loadingModal.value = false;
    }
};

const cancelWaiting = async (id) => {
    if (!confirm('Yakin ingin membatalkan disposisi ini? Aset akan kembali tersedia.')) return;

    loading.value = true;
    try {
        await axios.post(`/api/pemanfaatan/${id}/cancel-waiting`);
        alert('Disposisi waiting berhasil dibatalkan.');
        fetchData();
    } catch (error) {
        alert(error.response?.data?.message || 'Gagal membatalkan disposisi waiting.');
        loading.value = false;
    }
};

// --- Logic Modal 2: Upload (User) ---
// (Tidak ada perubahan di sini)
const openUploadModal = (item) => { selectedItem.value = item; showUploadModal.value = true; };
const closeUploadModal = () => { showUploadModal.value = false; selectedItem.value = null; formUpload.file = null; formUpload.agreement = false; };
const handleFileUpload = (event) => { formUpload.file = event.target.files[0]; };
const submitUploadPakta = async () => {
    loadingModal.value = true; const formData = new FormData(); formData.append('pakta_file', formUpload.file);
    try {
        await axios.post(`/api/pemanfaatan/${selectedItem.value.id}/upload-pakta`, formData);
        alert('Pakta Integritas berhasil diunggah.'); closeUploadModal(); fetchData();
    } catch (error) { alert(error.response?.data?.message || "Gagal mengunggah file."); } 
    finally { loadingModal.value = false; }
};

// --- Logic Modal 3: History (Admin) --- (DIUBAH)
const openHistoryModal = async (peminjamanId, barangNama) => {
    selectedItem.value = { barang: { nama: barangNama } }; // Simpan nama barang untuk judul modal
    showHistoryModal.value = true;
    loadingModal.value = true;
    try {
        // Panggil API log yang baru
        const response = await axios.get(`/api/pemanfaatan/history/${peminjamanId}`);
        historyItems.value = response.data; // Data log sekarang di sini
    } catch (error) { 
        alert('Gagal memuat riwayat log.'); 
        console.error(error);
    } 
    finally { loadingModal.value = false; }
};
const closeHistoryModal = () => {
    showHistoryModal.value = false;
    historyItems.value = [];
    selectedItem.value = null;
};

// --- Logic Modal 4: QR Code ---
// (Logika diubah sedikit agar lebih robust)
const showQrModal = (item) => {
    let barang = item.barang || item; 
    qrModal.url = item.qr_url || barang.qr_url; 
    qrModal.nama = barang.nama;
    qrModal.kode = barang.kode_barang;
    qrModal.show = true;
};
const closeQrModal = () => { qrModal.show = false; };

// --- Logic Modal 5: Reject/Re-upload ---
// (Tidak ada perubahan di sini)
const openRejectModal = (item, type) => {
    selectedItem.value = item;
    showRejectModal.type = type; 
    showRejectModal.show = true;
};
const closeRejectModal = () => {
    showRejectModal.show = false;
    selectedItem.value = null;
    formReject.notes = '';
};
const submitRejectPakta = async () => {
    if (!formReject.notes) { alert('Harap isi alasan penolakan.'); return; }
    loadingModal.value = true;
    try {
        await axios.post(`/api/pemanfaatan/${selectedItem.value.id}/reject-pakta`, { notes: formReject.notes });
        alert('Catatan berhasil dikirim ke pegawai.');
        closeRejectModal(); fetchData();
    } catch (error) { alert(error.response?.data?.message || "Gagal mengirim catatan."); } 
    finally { loadingModal.value = false; }
};

// --- Logic Approval (Admin) ---
// (Tidak ada perubahan di sini)
const approvePeminjaman = async (id) => {
    if (!confirm("Anda yakin ingin menyetujui Pakta Integritas ini?")) return;
    try {
        await axios.post(`/api/pemanfaatan/${id}/approve-pakta`);
        alert('Pemanfaatan aset disetujui.');
        fetchData();
    } catch (error) { alert(error.response?.data?.message || "Gagal menyetujui."); }
};

// --- Logic TARIK ASET (BARU) ---
const tarikAset = async (id) => {
    if (!confirm("Anda yakin ingin menarik aset ini? Aset akan dikembalikan ke stok dan status pemanfaatan ini akan ditutup.")) return;
    
    // Kita bisa gunakan loadingModal karena hanya ada 1 aksi yg bisa dilakukan
    loading.value = true; // Gunakan loading tabel utama agar terlihat
    try {
        await axios.post(`/api/pemanfaatan/${id}/tarik-aset`);
        alert('Aset berhasil ditarik/dikembalikan.');
        fetchData(); // Refresh data
    } catch (error) {
         alert(error.response?.data?.message || "Gagal menarik aset.");
         loading.value = false; // Hentikan loading jika error
    }
    // Loading akan otomatis false saat fetchData() selesai
};

onMounted(() => {
    fetchData();
});
</script>

<style>
/* Kustomisasi style Vue Multiselect agar sesuai tema */
.multiselect-mahulu {
    --ms-tag-bg: #005b96;
    --ms-ring-color: rgba(0, 91, 150, 0.3);
    --ms-radius: 0.375rem;
    min-height: 42px;
}
</style>