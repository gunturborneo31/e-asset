import { defineStore } from 'pinia';
import axios from 'axios';
import router from '../router';

export const useAuthStore = defineStore('auth', {
    // State awal
    state: () => ({
        user: JSON.parse(localStorage.getItem('user')) || null,
        token: localStorage.getItem('token') || null,
        loading: false,
        error: null,
    }),

    // Getters (computed properties untuk state)
    getters: {
        isAuthenticated: (state) => !!state.token,
        getUser: (state) => state.user,
        // Helper untuk cek role
        isSuperAdmin: (state) => state.user?.role === 'superadmin',
        isAdminBidang: (state) => state.user?.role === 'kepala_bidang', // Sesuaikan dengan enum database Anda
        isPegawai: (state) => state.user?.role === 'pegawai',
        // Gabungan role untuk akses tertentu
        isAdminOrSuper: (state) => ['superadmin', 'kepala_bidang'].includes(state.user?.role),
    },

    actions: {
        async login(credentials) {
            this.loading = true;
            this.error = null;
            try {
                await axios.get('/sanctum/csrf-cookie');
                const response = await axios.post('/api/login', credentials);
                
                const { access_token, user } = response.data;
                
                this.token = access_token;
                this.user = user;
                localStorage.setItem('token', access_token);
                localStorage.setItem('user', JSON.stringify(user));
                
                axios.defaults.headers.common['Authorization'] = `Bearer ${access_token}`;

                router.push({ name: 'Dashboard' });
            } catch (error) {
                if (error.response && error.response.data && error.response.data.message) {
                    this.error = error.response.data.message;
                } else {
                    this.error = 'Login gagal. Periksa koneksi atau kredensial Anda.';
                }
            } finally {
                this.loading = false;
            }
        },

        async logout() {
            try {
                await axios.post('/api/logout');
            } catch (error) {
                console.warn('Logout server error:', error);
            } finally {
                this.token = null;
                this.user = null;
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                delete axios.defaults.headers.common['Authorization'];
                router.push({ name: 'Login' });
            }
        },

        async checkAuth() {
            if (!this.token) return;
            try {
                axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
                const response = await axios.get('/api/user');
                this.user = response.data;
                localStorage.setItem('user', JSON.stringify(this.user));
            } catch (error) {
                // Jangan redirect ke login otomatis agar halaman publik (mis. /scan/:id) tetap bisa diakses.
                this.token = null;
                this.user = null;
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                delete axios.defaults.headers.common['Authorization'];
            }
        }
    }
});