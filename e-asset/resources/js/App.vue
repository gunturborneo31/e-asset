<template>
    <!-- Jika route memerlukan layout default (sidebar & navbar), gunakan MainLayout -->
    <component :is="layout">
        <router-view />
    </component>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

// Deteksi layout yang dipakai berdasarkan meta di router
const layout = computed(() => {
    return route.meta.layout || 'div'; // Default 'div' jika tidak ada layout khusus
});
</script>