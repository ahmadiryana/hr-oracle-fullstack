<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'
import EmployeeModal from '../components/EmployeeModal.vue'
import { useAuthStore } from '../stores/auth'
import { formatRupiah } from '../utils/format'

const router = useRouter()
const authStore = useAuthStore()

const employees = ref([])
const departments = ref([])
const search = ref('')
const selectedDept = ref('')
const loading = ref(false)

const showModal = ref(false)
const editingEmployee = ref(null)
const notification = ref({ message: '', type: 'success' })

const raiseForm = ref({ dept_id: '', percentage: 5 })
const raising = ref(false)

const pagination = ref({
  current_page: 1,
  last_page: 1,
  total: 0,
  from: 0,
  to: 0,
})
const perPage = ref(5)
let searchTimeout = null

const totalSalary = computed(() => {
  return employees.value.reduce((total, emp) => total + Number(emp.salary), 0)
})

const showNotification = (message, type = 'success') => {
  notification.value = { message, type }
  setTimeout(() => {
    notification.value = { message: '', type: 'success' }
  }, 4000)
}

const fetchDepartments = async () => {
  const res = await api.get('/departments')
  departments.value = res.data.data
}

const fetchEmployees = async (page = 1) => {
  loading.value = true
  try {
    const res = await api.get('/employees', {
        params: { 
            search: search.value,
            dept_id: selectedDept.value,
            page,
            per_page: perPage.value,
        },
    })
    employees.value = res.data.data

    // Simpan informasi halaman dari res.data.meta ke pagination.value
    pagination.value = {
      current_page: res.data.meta.current_page,
      last_page: res.data.meta.last_page,
      total: res.data.meta.total,
      from: res.data.meta.from ?? 0,
      to: res.data.meta.to ?? 0,
    }
  } catch (err) {
    if (err.response?.status === 401) {
      authStore.forceLogout()
      router.push('/login')
    }
  } finally {
    loading.value = false
  }
}

const openCreateModal = () => {
  editingEmployee.value = null
  showModal.value = true
}

const openEditModal = (emp) => {
  editingEmployee.value = emp
  showModal.value = true
}

const handleSaved = async (msg) => {
  showModal.value = false
  showNotification(msg)
  await fetchEmployees(pagination.value.current_page)
}

const handleDelete = async (emp) => {
  if (!confirm(`Yakin ingin menghapus ${emp.full_name} (${emp.nip})?`)) return
  try {
    await api.delete(`/employees/${emp.id}`)
    showNotification('Data karyawan berhasil dihapus!')
    await fetchEmployees(pagination.value.current_page)
  } catch (error) {
    console.error(error)
    showNotification('Gagal menghapus data karyawan', 'error')
  }
}

const handleRaiseSalary = async () => {
  if (!raiseForm.value.dept_id) {
    alert('Pilih departemen terlebih dahulu.')
    return
  }
  if (!confirm(`Naikkan gaji departemen terpilih sebesar ${raiseForm.value.percentage}%?`)) return

  raising.value = true
  try {
    const res = await api.post('/employees/raise-salary', raiseForm.value)
    showNotification(res.data.message)
    await fetchEmployees(pagination.value.current_page)
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menjalankan Stored Procedure.')
  } finally {
    raising.value = false
  }
}

const handleSearchInput = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchEmployees(1) // Selalu kembali ke halaman 1 saat kata kunci berubah
  }, 350)
}

const changePage = (page) => {
  if (page < 1 || page > pagination.value.last_page) return
  fetchEmployees(page)
}

const exporting = ref(false)

const handleExport = async () => {
  exporting.value = true
  try {
    // Panggil api.get('/employees/export', { ... })
    // Wajib sertakan params: { search: search.value, dept_id: selectedDept.value }
    // dan responseType: 'blob' agar Axios menerima file mentah, bukan JSON
    const res = await api.get('/employees/export', {
      params: { search: search.value, dept_id: selectedDept.value },
      responseType: 'blob',
    })

    // Membuat link download sementara di memori browser lalu mengkliknya otomatis
    const url = window.URL.createObjectURL(new Blob([res.data]))
    const link = document.createElement('a')
    link.href = url
    link.setAttribute('download', `laporan-karyawan-${new Date().toISOString().slice(0, 10)}.csv`)
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)

    showNotification('Laporan CSV berhasil diunduh!')
  } catch (err) {
    console.error(err)
    showNotification('Gagal mengekspor laporan CSV.', 'error')
  } finally {
    exporting.value = false
  }
}

onMounted(async () => {
  await fetchDepartments()
  await fetchEmployees()
})
</script>

<template>
  <div>
    <!-- Notifikasi -->
    <div
      v-if="notification.message"
      :class="notification.type === 'error'
        ? 'bg-red-100 text-red-800 border-red-300'
        : 'bg-emerald-100 text-emerald-800 border-emerald-300'"
      class="mb-4 p-3 border rounded-lg text-sm"
    >
      {{ notification.message }}
    </div>

    <!-- Bar Pencarian, Filter & Tombol Tambah -->
    <div class="flex flex-wrap gap-3 mb-5">
      <input
        v-model="search"
        @input="handleSearchInput"
        type="text"
        placeholder="Cari NIP atau nama karyawan..."
        class="flex-1 min-w-60 border border-slate-300 rounded-lg px-3 py-2 text-sm"
      />
      <select
        v-model="selectedDept"
        @change="fetchEmployees(1)"
        class="border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white"
      >
        <option value="">Semua Departemen</option>
        <option v-for="dept in departments" :key="dept.dept_id" :value="dept.dept_id">
          {{ dept.dept_name }}
        </option>
      </select>
      <button
        @click="openCreateModal"
        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm cursor-pointer"
      >
        + Tambah Karyawan
      </button>
      <button
        @click="handleExport"
        :disabled="exporting"
        class="bg-slate-700 hover:bg-slate-800 disabled:bg-slate-400 text-white font-semibold px-4 py-2 rounded-lg text-sm cursor-pointer"
      >
        {{ exporting ? 'Mengekspor...' : 'Export CSV' }}
      </button>
    </div>

    <!-- Tabel Karyawan -->
    <div v-if="loading" class="text-center py-8 text-slate-500 text-sm">
      Memuat data dari Oracle Database...
    </div>

    <table v-else class="w-full border-collapse text-sm">
      <thead>
        <tr class="bg-slate-200 text-left uppercase text-slate-700">
          <th class="p-3 border border-slate-300">NIP</th>
          <th class="p-3 border border-slate-300">Nama Lengkap</th>
          <th class="p-3 border border-slate-300">Departemen</th>
          <th class="p-3 border border-slate-300">Lokasi</th>
          <th class="p-3 border border-slate-300">Gaji Pokok</th>
          <th class="p-3 border border-slate-300 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="emp in employees" :key="emp.id" class="hover:bg-slate-50">
          <td class="p-3 border border-slate-200 font-mono">{{ emp.nip }}</td>
          <td class="p-3 border border-slate-200 font-medium">{{ emp.full_name }}</td>
          <td class="p-3 border border-slate-200">{{ emp.department?.name ?? '-' }}</td>
          <td class="p-3 border border-slate-200 text-slate-500">{{ emp.department?.location ?? '-' }}</td>
          <td class="p-3 border border-slate-200 font-semibold text-emerald-700">{{ formatRupiah(emp.salary) }}</td>
          <td class="p-3 border border-slate-200 text-center">
            <div class="flex justify-center gap-2">
              <button
                @click="openEditModal(emp)"
                class="bg-amber-100 hover:bg-amber-200 text-amber-800 px-2.5 py-1 rounded text-xs font-semibold cursor-pointer"
              >
                Edit
              </button>
              <button
                @click="handleDelete(emp)"
                class="bg-red-100 hover:bg-red-200 text-red-700 px-2.5 py-1 rounded text-xs font-semibold cursor-pointer"
              >
                Hapus
              </button>
            </div>
          </td>
        </tr>
        <tr v-if="employees.length === 0">
          <td colspan="6" class="p-6 text-center text-slate-500">
            Tidak ada data karyawan yang cocok.
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Kontrol Pagination -->
    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
    <div>
        Menampilkan
        <span class="font-semibold text-slate-800">{{ pagination.from }}–{{ pagination.to }}</span>
        dari
        <span class="font-semibold text-slate-800">{{ pagination.total }}</span>
        karyawan
    </div>

    <div class="flex items-center gap-2">
        <button
        @click="changePage(pagination.current_page - 1)"
        :disabled="pagination.current_page <= 1"
        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
        >
        &larr; Sebelumnya
        </button>

        <span class="px-2 font-medium text-slate-700">
        Halaman {{ pagination.current_page }} / {{ pagination.last_page }}
        </span>

        <button
        @click="changePage(pagination.current_page + 1)"
        :disabled="pagination.current_page >= pagination.last_page"
        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
        >
        Berikutnya &rarr;
        </button>
    </div>
    </div>

    <div class="mt-4 text-right font-bold text-slate-700 text-sm">
      Total Pengeluaran Gaji (Halaman Ini):
      <span class="text-emerald-700">{{ formatRupiah(totalSalary) }}</span>
    </div>

    <!-- Panel Kenaikan Gaji Massal (Oracle PL/SQL) -->
    <div class="mt-8 pt-6 border-t border-slate-200">
      <h2 class="text-base font-bold text-slate-800 mb-3">
        Kenaikan Gaji Massal (Oracle PL/SQL Stored Procedure)
      </h2>
      <form
        @submit.prevent="handleRaiseSalary"
        class="flex flex-wrap items-end gap-3 bg-slate-50 p-4 rounded-lg border border-slate-200"
      >
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Departemen</label>
          <select v-model="raiseForm.dept_id" class="border border-slate-300 rounded-lg p-2 text-sm bg-white">
            <option value="">-- Pilih Departemen --</option>
            <option v-for="dept in departments" :key="dept.dept_id" :value="dept.dept_id">
              {{ dept.dept_name }}
            </option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Persentase (%)</label>
          <input
            v-model="raiseForm.percentage"
            type="number"
            min="1"
            max="50"
            class="border border-slate-300 rounded-lg p-2 text-sm w-28 bg-white"
          />
        </div>
        <button
          type="submit"
          :disabled="raising"
          class="bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-300 text-white font-semibold px-4 py-2 rounded-lg text-sm cursor-pointer"
        >
          {{ raising ? 'Memproses...' : 'Jalankan Stored Procedure' }}
        </button>
      </form>
    </div>

    <EmployeeModal
      v-if="showModal"
      :employee="editingEmployee"
      :departments="departments"
      @close="showModal = false"
      @saved="handleSaved"
    />
  </div>
</template>