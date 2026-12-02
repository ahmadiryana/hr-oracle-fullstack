import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import LoginView from '../views/LoginView.vue'
import EmployeesView from '../views/EmployeesView.vue'
import SalaryLogsView from '../views/SalaryLogsView.vue'

const routes = [
    { path: '/:pathMatch(.*)*', redirect: '/employees' },
    { path: '/', redirect: '/employees' },
    {
        path: '/login',
        name: 'login',
        component: LoginView,
        meta: { guestOnly: true },
    },
    {
        path: '/employees',
        name: 'employees',
        component: EmployeesView,
        meta: { requiresAuth: true },
    },
    {
        path: '/salary-logs',
        name: 'salary-logs',
        component: SalaryLogsView,
        meta: { requiresAuth: true },
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

// Navigation Guard: dijalankan otomatis sebelum berpindah halaman
router.beforeEach((to) => {
    const authStore = useAuthStore()

    // Lengkapi aturan satpam navigasi berikut:
    // 1. Jika halaman tujuan punya to.meta.requiresAuth DAN !authStore.isLoggedIn -> return '/login'
    // 2. Jika halaman tujuan punya to.meta.guestOnly DAN authStore.isLoggedIn -> return '/employees'

    if (to.meta.requiresAuth && !authStore.isLoggedIn) {
        return '/login'
    }
    if (to.meta.guestOnly && authStore.isLoggedIn) {
        return '/employees'
    }
})

export default router