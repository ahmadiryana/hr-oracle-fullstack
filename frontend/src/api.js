import axios from 'axios'

const api = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api',
    headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
    },
})

// Interceptor: otomatis menyisipkan token Sanctum dari localStorage di setiap request
api.interceptors.request.use((config) => {
    const token = localStorage.getItem('hr_token')
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }
    return config
})

export default api