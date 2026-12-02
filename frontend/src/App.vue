<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from './stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login');
}
</script>

<template>
  <!-- Halaman publik (misal /login) tampil layar penuh tanpa bingkai dashboard -->
  <RouterView v-if="!authStore.isLoggedIn" />

  <!-- Halaman terproteksi dibungkus layout Dashboard -->
  <div v-else class="min-h-screen bg-slate-100 p-8 font-sans text-slate-800">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-md">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-200">
        <div>
          <h1 class="text-2xl font-bold text-slate-900">HR Portal — Vue 3 + Oracle</h1>
          <p class="text-sm text-slate-500">Arsitektur Multi-Page (Vue Router + Pinia + Sanctum)</p>
        </div>
        <button
          @click="handleLogout"
          class="bg-red-100 hover:bg-red-200 text-red-700 font-semibold px-4 py-2 rounded-lg text-sm cursor-pointer"
        >
          Logout
        </button>
      </div>

      <!-- Navigasi URL Nyata dengan RouterLink -->
      <nav class="flex gap-2 mb-5 border-b border-slate-200">
        <RouterLink
          to="/employees"
          active-class="border-b-2 border-blue-600 text-blue-600 font-semibold"
          class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700"
        >
          Daftar Karyawan
        </RouterLink>
        <RouterLink
          to="/salary-logs"
          active-class="border-b-2 border-blue-600 text-blue-600 font-semibold"
          class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700"
        >
          Riwayat Audit Gaji (Trigger)
        </RouterLink>
      </nav>

      <!-- Halaman aktif (/employees atau /salary-logs) otomatis dirender di sini -->
      <RouterView />
    </div>
  </div>
</template>