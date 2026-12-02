<script setup>
import { ref, watch } from 'vue'
import api from '../api'

// Menerima data dari induk (App.vue)
const props = defineProps({
  employee: { type: Object, default: null }, // null = mode Tambah, terisi = mode Edit
  departments: { type: Array, required: true },
})

// Mengirim sinyal kembali ke induk (App.vue)
const emit = defineEmits(['close', 'saved'])

const form = ref({
  nip: '',
  full_name: '',
  dept_id: '',
  salary: '',
})
const errors = ref({})
const loading = ref(false)

// Otomatis mengisi form saat mode Edit dibuka, atau mengosongkannya saat mode Tambah
watch(
  () => props.employee,
  (val) => {
    errors.value = {}
    if (val) {
      form.value = {
        nip: val.nip,
        full_name: val.full_name,
        dept_id: val.department?.id ?? '',
        salary: val.salary,
      }
    } else {
      form.value = { nip: '', full_name: '', dept_id: '', salary: '' }
    }
  },
  { immediate: true }
)

const handleSubmit = async () => {
  errors.value = {}
  loading.value = true

  try {
    // Bedakan request berdasarkan props.employee
    // - Jika props.employee ada (Mode Edit): panggil await api.put(`/employees/${props.employee.id}`, form.value)
    // - Jika tidak ada (Mode Tambah): panggil await api.post('/employees', form.value)
    // Lalu panggil emit('saved', props.employee ? 'Data karyawan berhasil diperbarui!' : 'Karyawan baru berhasil ditambahkan!')
    if (props.employee) {
      await api.put(`/employees/${props.employee.id}`, form.value)
      emit('saved', 'Data karyawan berhasil diperbarui!')
    } else {
      await api.post('/employees', form.value)
      emit('saved', 'Karyawan baru berhasil ditambahkan!')
    }
  } catch (err) {
    // Menangkap error validasi 422 dari Laravel (misal NIP duplikat atau gaji < 1.000.000)
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors
    } else {
      alert(err.response?.data?.message || 'Terjadi kesalahan pada server.')
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <!-- Backdrop gelap transparan -->
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
      <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-200">
        <h2 class="text-lg font-bold text-slate-900">
          {{ employee ? 'Edit Data Karyawan' : 'Tambah Karyawan Baru' }}
        </h2>
        <button @click="emit('close')" class="text-slate-400 hover:text-slate-600 text-xl cursor-pointer">
          &times;
        </button>
      </div>

      <form @submit.prevent="handleSubmit" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">NIP</label>
          <input v-model="form.nip" type="text" placeholder="Contoh: EMP010"
            class="w-full border border-slate-300 rounded-lg p-2 text-sm" />
          <p v-if="errors.nip" class="text-red-600 text-xs mt-1">{{ errors.nip[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
          <input v-model="form.full_name" type="text" placeholder="Nama karyawan..."
            class="w-full border border-slate-300 rounded-lg p-2 text-sm" />
          <p v-if="errors.full_name" class="text-red-600 text-xs mt-1">{{ errors.full_name[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Departemen</label>
          <select v-model="form.dept_id" class="w-full border border-slate-300 rounded-lg p-2 text-sm bg-white">
            <option value="">-- Pilih Departemen --</option>
            <option v-for="dept in departments" :key="dept.dept_id" :value="dept.dept_id">
              {{ dept.dept_name }}
            </option>
          </select>
          <p v-if="errors.dept_id" class="text-red-600 text-xs mt-1">{{ errors.dept_id[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Gaji Pokok (Rp)</label>
          <input v-model="form.salary" type="number" placeholder="6500000"
            class="w-full border border-slate-300 rounded-lg p-2 text-sm" />
          <p v-if="errors.salary" class="text-red-600 text-xs mt-1">{{ errors.salary[0] }}</p>
        </div>

        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="emit('close')"
            class="px-4 py-2 text-sm rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 cursor-pointer">
            Batal
          </button>
          <button type="submit" :disabled="loading"
            class="px-4 py-2 text-sm rounded-lg bg-blue-600 hover:bg-blue-700 disabled:bg-blue-300 text-white font-semibold cursor-pointer">
            {{ loading ? 'Menyimpan...' : 'Simpan' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>