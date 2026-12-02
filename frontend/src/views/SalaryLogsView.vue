<script setup>
import { ref, onMounted } from 'vue'
import api from '../api'
import { formatRupiah } from '../utils/format'

const logs = ref([])
const loading = ref(false)

const fetchLogs = async () => {
  loading.value = true
  try {
    // Panggil api.get('/salary-logs') lalu simpan res.data.data ke logs.value
    const res = await api.get('/salary-logs')
    logs.value = res.data.data
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal memuat riwayat audit gaji.')
  } finally {
    loading.value = false
  }
}

onMounted(fetchLogs)
</script>

<template>
  <div>
    <div class="flex justify-between items-center mb-4">
      <p class="text-sm text-slate-500">
        Direkam otomatis oleh Oracle Trigger (<code class="font-mono text-slate-700">trg_audit_salary</code>)
      </p>
      <button
        @click="fetchLogs"
        class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-3 py-1.5 rounded-lg cursor-pointer"
      >
        Refresh Log
      </button>
    </div>

    <div v-if="loading" class="text-center py-8 text-slate-500 text-sm">
      Memuat riwayat audit dari Oracle...
    </div>

    <table v-else class="w-full border-collapse text-sm">
      <thead>
        <tr class="bg-slate-200 text-left uppercase text-slate-700">
          <th class="p-3 border border-slate-300">Log ID</th>
          <th class="p-3 border border-slate-300">Karyawan</th>
          <th class="p-3 border border-slate-300">Gaji Lama</th>
          <th class="p-3 border border-slate-300">Gaji Baru</th>
          <th class="p-3 border border-slate-300">Waktu Perubahan</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="log in logs" :key="log.log_id" class="hover:bg-slate-50">
          <td class="p-3 border border-slate-200 font-mono">#{{ log.log_id }}</td>
          <td class="p-3 border border-slate-200 font-medium">
            {{ log.full_name ?? `Karyawan Dihapus (ID: ${log.emp_id})` }}
            <span v-if="log.nip" class="text-xs text-slate-400 font-mono">({{ log.nip }})</span>
          </td>
          <td class="p-3 border border-slate-200 text-slate-600">{{ formatRupiah(log.old_salary) }}</td>
          <td class="p-3 border border-slate-200 font-bold text-emerald-700">{{ formatRupiah(log.new_salary) }}</td>
          <td class="p-3 border border-slate-200 text-xs text-slate-500">{{ log.changed_at }}</td>
        </tr>
        <tr v-if="logs.length === 0">
          <td colspan="5" class="p-6 text-center text-slate-500">
            Belum ada riwayat perubahan gaji.
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>