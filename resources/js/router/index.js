import { createRouter, createWebHistory } from 'vue-router';

// Import Layouts
import MainLayout from '../layouts/MainLayout.vue';
import AuthLayout from '../layouts/AuthLayout.vue';

// Import Pages (Lazy loading)
const Login = () => import('../pages/auth/Login.vue');
const Dashboard = () => import('../pages/Dashboard.vue');
const NotFound = () => import('../pages/NotFound.vue');

// Master Data
const MasterKodeAsset = () => import('../pages/master/kode_asset/Index.vue');
const MasterJabatan = () => import('../pages/master/jabatan/Index.vue');
const MasterUser = () => import('../pages/master/user/Index.vue');

// Aset
const AsetIndex = () => import('../pages/aset/pencatatan/Index.vue');
const AsetForm = () => import('../pages/aset/pencatatan/Form.vue');

// Public
const ScanResult = () => import('../pages/public/ScanResult.vue');

// Pemanfaatan
const PemanfaatanAset = () => import('../pages/aset/pemanfaatan/Index.vue');
const ResumePaktaIntegritas = () => import('../pages/resume/pakta_integritas/Index.vue');

const routes = [
    {
        path: '/',
        redirect: '/login'
    },
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { layout: AuthLayout, guestOnly: true }
    },
    {
        path: '/dashboard',
        name: 'Dashboard',
        component: Dashboard,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    // --- MASTER DATA ---
    {
        path: '/master/kode-aset',
        name: 'Master Kode Aset',
        component: MasterKodeAsset,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    {
        path: '/master/jabatan',
        name: 'Master Jabatan',
        component: MasterJabatan,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    {
        path: '/master/users',
        name: 'Master Data User',
        component: MasterUser,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    // --- PENCATATAN ASET ---
    {
        path: '/aset/pencatatan',
        name: 'Pencatatan Aset',
        component: AsetIndex,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    {
        path: '/aset/pencatatan/create',
        name: 'Tambah Aset',
        component: AsetForm,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    {
        path: '/aset/pencatatan/:id/edit', // Hanya satu kali
        name: 'Edit Aset',
        component: AsetForm,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    // --- ROUTE PUBLIK (SCAN QR) ---
    {
        path: '/scan/:id',
        name: 'Detail Aset Publik',
        component: ScanResult,
        meta: { layout: 'div' } 
    },
    // --- PEMANFAATAN ASET ---
    {
        path: '/aset/pemanfaatan',
        name: 'Pemanfaatan Aset',
        component: PemanfaatanAset,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    {
        path: '/resume/pakta-integritas',
        name: 'Resume Pakta Integritas',
        component: ResumePaktaIntegritas,
        meta: { layout: MainLayout, requiresAuth: true }
    },
    // 404 Not Found
    {
        path: '/:pathMatch(.*)*',
        name: 'NotFound',
        component: NotFound,
        meta: { layout: 'div' }
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// --- NAVIGATION GUARD ---
router.beforeEach((to, from, next) => {
    const isAuthenticated = localStorage.getItem('token');

    if (to.meta.requiresAuth && !isAuthenticated) {
        next({ name: 'Login' });
    }
    else if (to.meta.guestOnly && isAuthenticated) {
        next({ name: 'Dashboard' });
    }
    else {
        next();
    }
});

export default router;