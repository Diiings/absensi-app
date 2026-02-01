<template>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
      <p class="text-gray-500">Selamat datang di Sistem Absensi Kantor.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      
      <div class="bg-white p-8 rounded-lg shadow-lg border-t-4 border-blue-500">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">⏱️ Mesin Absensi</h2>
        <p class="mb-6 text-gray-600">Silakan pilih nama pegawai untuk melakukan absensi hari ini.</p>
        
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pegawai</label>
            <select v-model="selectedEmployeeId" class="w-full border p-3 rounded bg-gray-50 focus:ring-2 focus:ring-blue-500">
              <option value="" disabled>-- Pilih Nama --</option>
              <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                {{ emp.name }} - {{ emp.nip }}
              </option>
            </select>
          </div>
          
          <button @click="doAttendance" class="w-full bg-blue-600 text-white font-bold py-3 rounded hover:bg-blue-700 transition transform active:scale-95">
            📍 TEKAN UNTUK ABSEN
          </button>
        </div>
      </div>

      <div class="bg-gradient-to-br from-purple-600 to-indigo-700 p-8 rounded-lg shadow-lg text-white">
        <h2 class="text-2xl font-bold mb-4">Statistik Cepat</h2>
        <div class="space-y-4">
          <div class="bg-white/20 p-4 rounded backdrop-blur-sm">
            <div class="text-3xl font-bold">{{ employees.length }}</div>
            <div class="text-sm opacity-80">Total Pegawai Terdaftar</div>
          </div>
          <div class="bg-white/20 p-4 rounded backdrop-blur-sm">
            <div class="text-sm opacity-80 mb-2">Perlu lihat rekap bulanan?</div>
            <NuxtLink to="/laporan" class="inline-block bg-white text-purple-700 px-4 py-2 rounded font-bold hover:bg-gray-100 text-sm">
              Buka Laporan &rarr;
            </NuxtLink>
          </div>
        </div>
      </div>

    </div>
</template>

<script setup>
const config = useRuntimeConfig()
const token = useCookie('token')
const employees = ref([])
const selectedEmployeeId = ref('')

// Kita tetap butuh fetchEmployees untuk mengisi dropdown absensi
const fetchEmployees = async () => {
  const data = await $fetch(`${config.public.apiBase}/employees`, {
    headers: { Authorization: `Bearer ${token.value}` }
  })
  employees.value = data
}

const doAttendance = async () => {
  if (!selectedEmployeeId.value) return alert('Pilih pegawai dulu!')
  try {
    await $fetch(`${config.public.apiBase}/attendance`, {
      method: 'POST',
      body: { employee_id: selectedEmployeeId.value },
      headers: { Authorization: `Bearer ${token.value}` }
    })
    alert('✅ Absensi Berhasil Dicatat!')
  } catch (error) {
    alert('Gagal absen (Mungkin server error)')
  }
}

onMounted(() => fetchEmployees())
</script>