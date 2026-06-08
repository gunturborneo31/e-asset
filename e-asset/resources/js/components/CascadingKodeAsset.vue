<template>
    <div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <!-- LEVEL 1 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Level 1 (Kelompok)</label>
                <Multiselect v-model="pick.k1" :options="opts.k1" placeholder="Pilih Kelompok" :searchable="true" :loading="loading.k1" class="multiselect-mahulu" />
            </div>
            <!-- LEVEL 2 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Level 2 (Sub Kelompok)</label>
                <Multiselect v-model="pick.k2" :options="opts.k2" placeholder="Pilih Sub Kelompok" :searchable="true" :disabled="!pick.k1" :loading="loading.k2" class="multiselect-mahulu" />
            </div>
            <!-- LEVEL 3 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Level 3 (Jenis)</label>
                <Multiselect v-model="pick.k3" :options="opts.k3" placeholder="Pilih Jenis" :searchable="true" :disabled="!pick.k2" :loading="loading.k3" class="multiselect-mahulu" />
            </div>
            <!-- LEVEL 4 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Level 4 (Objek)</label>
                <Multiselect v-model="pick.k4" :options="opts.k4" placeholder="Pilih Objek" :searchable="true" :disabled="!pick.k3" :loading="loading.k4" class="multiselect-mahulu" />
            </div>
             <!-- LEVEL 5 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Level 5 (Rincian Objek)</label>
                <Multiselect v-model="pick.k5" :options="opts.k5" placeholder="Pilih Rincian" :searchable="true" :disabled="!pick.k4" :loading="loading.k5" class="multiselect-mahulu" />
            </div>
             <!-- LEVEL 6 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Level 6 (Sub Rincian)</label>
                <Multiselect v-model="pick.k6" :options="opts.k6" placeholder="Pilih Sub Rincian" :searchable="true" :disabled="!pick.k5" :loading="loading.k6" class="multiselect-mahulu" />
            </div>
        </div>

        <!-- Preview Kode -->
        <div v-if="baseKode" class="p-3 bg-blue-50 text-mahulu-blue rounded-lg border border-blue-100 flex justify-between items-center">
            <span class="text-sm font-medium">Kode Aset:</span>
            <span class="font-mono font-bold text-lg tracking-wider bg-white px-3 py-1 rounded shadow-sm">{{ baseKode }}</span>
        </div>
    </div>
</template>

<script setup>
import { reactive, computed, watch, onMounted, ref } from 'vue';
import axios from 'axios';
import Multiselect from '@vueform/multiselect';
import '@vueform/multiselect/themes/default.css';

const emit = defineEmits(['update:modelValue']);
// Tambahkan prop 'initialValue' untuk menerima data saat edit
const props = defineProps({
    modelValue: String,
    initialValue: String
});

const pick = reactive({ k1: null, k2: null, k3: null, k4: null, k5: null, k6: null });
const opts = reactive({ k1: [], k2: [], k3: [], k4: [], k5: [], k6: [] });
const loading = reactive({ k1: false, k2: false, k3: false, k4: false, k5: false, k6: false });
// Flag untuk menandai sedang proses pengisian data awal (agar watcher tidak reset data)
const isHydrating = ref(false);

const baseKode = computed(() => {
    return [pick.k1, pick.k2, pick.k3, pick.k4, pick.k5, pick.k6].filter(Boolean).join('');
});

watch(baseKode, (newVal) => {
    // Jangan emit update saat sedang hydrating agar form parent tidak dianggap 'dirty' prematur
    if (!isHydrating.value) {
        emit('update:modelValue', newVal);
    }
});

// --- WATCHERS dengan Guard 'isHydrating' ---
watch(() => pick.k1, (val) => {
    if (isHydrating.value) return; // Skip reset jika sedang hydrating
    pick.k2 = null; pick.k3 = null; pick.k4 = null; pick.k5 = null; pick.k6 = null;
    opts.k2 = []; opts.k3 = []; opts.k4 = []; opts.k5 = []; opts.k6 = [];
    if (val) loadLevel('kode_2', 'k2');
});
watch(() => pick.k2, (val) => {
    if (isHydrating.value) return;
    pick.k3 = null; pick.k4 = null; pick.k5 = null; pick.k6 = null;
    opts.k3 = []; opts.k4 = []; opts.k5 = []; opts.k6 = [];
    if (val) loadLevel('kode_3', 'k3');
});
watch(() => pick.k3, (val) => {
    if (isHydrating.value) return;
    pick.k4 = null; pick.k5 = null; pick.k6 = null;
    opts.k4 = []; opts.k5 = []; opts.k6 = [];
    if (val) loadLevel('kode_4', 'k4');
});
watch(() => pick.k4, (val) => {
    if (isHydrating.value) return;
    pick.k5 = null; pick.k6 = null;
    opts.k5 = []; opts.k6 = [];
    if (val) loadLevel('kode_5', 'k5');
});
watch(() => pick.k5, (val) => {
    if (isHydrating.value) return;
    pick.k6 = null;
    opts.k6 = [];
    if (val) loadLevel('kode_6', 'k6');
});

const loadLevel = async (tipeDb, stateKey) => {
    loading[stateKey] = true;
    try {
        const response = await axios.get('/api/kode-assets/level', { params: { tipe: tipeDb } });
        opts[stateKey] = response.data;
    } catch (e) {
        console.error(`Error load ${stateKey}:`, e);
    } finally {
        loading[stateKey] = false;
    }
};

// Fungsi HYDRATE (Pengisian Data Awal untuk Edit)
const hydrate = async (fullKode) => {
    if (!fullKode) return;
    console.log("[DEBUG] Hydrating CascadingDropdown with:", fullKode);
    isHydrating.value = true; // Aktifkan flag

    try {
        // Split kode berdasarkan titik. Contoh: "1.3.5.01.01.01" -> ["1", "3", "5", "01", "01", "01"]
        const parts = fullKode.split('.');

        // Level 1 (biasanya tanpa titik di depan di DB Anda, misal "1")
        if (parts.length > 0) {
             pick.k1 = parts[0];
             await loadLevel('kode_2', 'k2'); // Tunggu load level 2 selesai
        }
        // Level 2 (di DB pakai titik, misal ".3")
        if (parts.length > 1) {
             pick.k2 = '.' + parts[1];
             await loadLevel('kode_3', 'k3');
        }
        // Level 3
        if (parts.length > 2) {
             pick.k3 = '.' + parts[2];
             await loadLevel('kode_4', 'k4');
        }
        // Level 4
        if (parts.length > 3) {
             pick.k4 = '.' + parts[3];
             await loadLevel('kode_5', 'k5');
        }
        // Level 5
        if (parts.length > 4) {
             pick.k5 = '.' + parts[4];
             await loadLevel('kode_6', 'k6');
        }
        // Level 6
        if (parts.length > 5) {
             pick.k6 = '.' + parts[5];
        }
        
        // Emit nilai awal ke parent setelah selesai semua
        emit('update:modelValue', fullKode);

    } catch (error) {
        console.error("Gagal melakukan hidrasi data:", error);
    } finally {
        // Beri sedikit jeda sebelum mematikan flag isHydrating agar watcher stabil
        setTimeout(() => {
            isHydrating.value = false;
        }, 500);
    }
};

// Watch prop initialValue dari parent
watch(() => props.initialValue, (newVal) => {
    if (newVal && newVal !== baseKode.value) {
        hydrate(newVal);
    }
}, { immediate: true });

onMounted(() => {
    loadLevel('kode_1', 'k1');
});
</script>

<style>
.multiselect-mahulu {
    --ms-tag-bg: #005b96;
    --ms-ring-color: rgba(0, 91, 150, 0.3);
    --ms-radius: 0.375rem;
    min-height: 42px;
}
</style>