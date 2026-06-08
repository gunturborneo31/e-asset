<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="text-center px-4">
            <h1 class="text-9xl font-bold text-mahulu-blue">404</h1>
            <p class="text-2xl md:text-3xl font-light mt-4 text-gray-600">
                Oops! Halaman tidak ditemukan.
            </p>
            <p class="mt-4 text-gray-500">
                Sepertinya Anda tersesat. Halaman yang Anda cari tidak ada.
            </p>
            <div class="mt-8">
                <!-- Gunakan router-link untuk navigasi SPA tanpa reload -->
                <router-link to="/dashboard" class="px-6 py-3 bg-mahulu-blue text-white rounded-md hover:bg-mahulu-blue-dark transition-colors shadow-md">
                    Kembali ke Dashboard
                </router-link>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'NotFound'
}
</script>