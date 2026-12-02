import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../api'

export const useAuthStore = defineStore('auth', () => {
    const token = ref(localStorage.getItem('hr_token') || null)
    const isLoggedIn = computed(() => !!token.value)

    const login = async (email, password) => {
        const res = await api.post('/login', { email, password })
        token.value = res.data.access_token
        localStorage.setItem('hr_token', res.data.access_token)
    }

    const logout = async () => {
        try {
            await api.post('/logout')
        } finally {
            token.value = null
            localStorage.removeItem('hr_token')
        }
    }

    // Dipakai saat server membalas 401 (token kadaluarsa/dicabut)
    const forceLogout = () => {
        token.value = null
        localStorage.removeItem('hr_token')
    }

    return { token, isLoggedIn, login, logout, forceLogout }
})