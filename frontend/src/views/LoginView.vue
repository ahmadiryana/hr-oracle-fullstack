<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

// Mendefinisikan event yang akan dikirim ke App.vue saat login sukses
const router = useRouter()
const authStore = useAuthStore()

const email = ref('admin@hr.local')
const password = ref('')
const errorMessage = ref('')
const loading = ref(false)

const handleLogin = async () => {
  errorMessage.value = ''
  loading.value = true

  try {
    await authStore.login(email.value, password.value)
    // Arahkan pengguna ke halaman '/employees' menggunakan router.push(...)
    router.push('/employees')    
  } catch (err) {
    errorMessage.value = err.response?.data?.message || 'Gagal terhubung ke server Laravel.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
      <h1 class="text-2xl font-bold text-slate-900 mb-1">Login HR Portal</h1>
      <p class="text-sm text-slate-500 mb-6">Masuk menggunakan akun Sanctum Laravel + Oracle</p>

      <div v-if="errorMessage" class="mb-4 p-3 bg-red-100 text-red-700 border border-red-300 rounded-lg text-sm">
        {{ errorMessage }}
      </div>

      <form @submit.prevent="handleLogin" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
          <input
            v-model="email"
            type="email"
            required
            class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
          <input
            v-model="password"
            type="password"
            required
            placeholder="password123"
            class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-blue-300 text-white font-semibold py-2.5 rounded-lg transition cursor-pointer"
        >
          {{ loading ? 'Memverifikasi...' : 'Masuk' }}
        </button>
      </form>
    </div>
  </div>
</template>