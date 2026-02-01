<template>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">Laporan Bulanan</h1>
          <p class="text-gray-600">Rekapitulasi kehadiran pegawai.</p>
        </div>
        
        <button 
          @click="downloadPdf" 
          :disabled="isLoading"
          class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded flex items-center gap-2 transition shadow-md disabled:opacity-50">
          <span v-if="isLoading">⏳ Memproses...</span>
          <span v-else>📄 Export PDF</span>
        </button>
      </div>

      <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead class="bg-gray-800 text-white">
            <tr>
              <th class="p-3">Nama Pegawai</th>
              <th class="p-3">NIP</th>
              <th class="p-3 text-center">Hari Kerja</th>
              <th class="p-3 text-center bg-green-700">Hadir</th>
              <th class="p-3 text-center bg-red-700">Absen</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(row, index) in reportData" :key="index" class="border-b hover:bg-gray-50">
              <td class="p-3 font-medium">{{ row.name }}</td>
              <td class="p-3 text-gray-500">{{ row.nip }}</td>
              <td class="p-3 text-center">{{ row.total_working_days }}</td>
              <td class="p-3 text-center font-bold text-green-600">{{ row.days_present }}</td>
              <td class="p-3 text-center font-bold text-red-600">{{ row.days_absent }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
</template>

<script setup>
const config = useRuntimeConfig()
const token = useCookie('token')
const isLoading = ref(false)

// Fetch Data Tampilan Tabel (JSON)
const { data: reportData } = await useFetch(`${config.public.apiBase}/report`, {
  headers: { Authorization: `Bearer ${token.value}` }
})

// Fungsi Download PDF (Blob)
const downloadPdf = async () => {
  isLoading.value = true
  try {
    // 1. Request ke API dengan responseType 'blob' (PENTING!)
    const response = await $fetch(`${config.public.apiBase}/report/export`, {
      headers: { Authorization: `Bearer ${token.value}` },
      responseType: 'blob' 
    })

    // 2. Buat URL object dari blob data
    const url = window.URL.createObjectURL(response)
    
    // 3. Buat elemen link <a> palsu untuk men-trigger download browser
    const link = document.createElement('a')
    link.href = url
    link.setAttribute('download', `Laporan_Bulanan_${new Date().toISOString().slice(0,10)}.pdf`) // Nama file
    document.body.appendChild(link)
    link.click() // Klik otomatis
    
    // 4. Bersihkan
    document.body.removeChild(link)
    window.URL.revokeObjectURL(url)

  } catch (error) {
    alert('Gagal mendownload PDF')
    console.error(error)
  } finally {
    isLoading.value = false
  }
}
</script>