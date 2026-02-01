<template>
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Manajemen Data Pegawai</h1>

    <div class="bg-white p-6 rounded shadow mb-8">
      <form @submit.prevent="handleSubmit">
        <div class="flex justify-between items-center mb-4">
          <h3 class="font-semibold text-lg" :class="isEditing ? 'text-yellow-600' : 'text-blue-600'">
            {{ isEditing ? '✏️ Edit Pegawai' : '➕ Tambah Pegawai Baru' }}
          </h3>
          <button v-if="isEditing" type="button" @click="resetForm" class="text-sm text-gray-500 underline">Batal</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <input v-model="form.nip" placeholder="NIP" class="border p-2 rounded" required />
          <input v-model="form.name" placeholder="Nama Lengkap" class="border p-2 rounded" required />
          <input v-model="form.position" placeholder="Jabatan" class="border p-2 rounded" required />
          <button type="submit" class="text-white px-4 py-2 rounded font-medium"
            :class="isEditing ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-blue-600 hover:bg-blue-700'">
            {{ isEditing ? 'Update' : 'Simpan' }}
          </button>
        </div>
      </form>
    </div>

    <div class="bg-white p-6 rounded shadow h-full flex flex-col">
      <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-lg">Daftar Pegawai</h3>
        
        <div class="flex gap-2">
          <select v-model="searchType" class="border p-2 rounded text-sm bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">
            <option value="name">Nama</option>
            <option value="nip">NIP</option>
          </select>
          <input v-model="searchKeyword" placeholder="Cari data..." class="border p-2 rounded text-sm w-48 focus:ring-2 focus:ring-blue-500 outline-none" />
        </div>
      </div>

      <div class="overflow-y-auto max-h-[500px] border rounded custom-scrollbar">
        <table class="w-full text-left border-collapse">
          
          <thead class="bg-gray-100 border-b sticky top-0 z-10 shadow-sm">
            <tr>
              <th class="p-3 font-semibold text-gray-700">NIP</th>
              <th class="p-3 font-semibold text-gray-700">Nama</th>
              <th class="p-3 font-semibold text-gray-700">Jabatan</th>
              <th class="p-3 text-center font-semibold text-gray-700">Aksi</th>
            </tr>
          </thead>
          
          <tbody class="divide-y divide-gray-100">
            <tr v-for="emp in filteredEmployees" :key="emp.id" class="hover:bg-blue-50 transition-colors">
              <td class="p-3 text-gray-600">{{ emp.nip }}</td>
              <td class="p-3 font-medium text-gray-800">{{ emp.name }}</td>
              <td class="p-3 text-gray-500 text-sm">{{ emp.position }}</td>
              <td class="p-3 text-center space-x-2">
                <button @click="startEdit(emp)" class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs hover:bg-yellow-200 font-medium">
                  Edit
                </button>
                <button @click="deleteEmployee(emp.id)" class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs hover:bg-red-200 font-medium">
                  Hapus
                </button>
              </td>
            </tr>
            <tr v-if="filteredEmployees.length === 0">
              <td colspan="4" class="p-8 text-center text-gray-400 italic">
                Data tidak ditemukan atau belum ada data.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div class="mt-2 text-xs text-gray-400 text-right">
        Menampilkan {{ filteredEmployees.length }} data
      </div>
    </div>
</template>

<script setup>
const config = useRuntimeConfig()
const token = useCookie('token')
const employees = ref([])

// State Form & Search
const form = reactive({ nip: '', name: '', position: '' })
const isEditing = ref(false)
const editId = ref(null)
const searchKeyword = ref('')
const searchType = ref('name')

// Computed Filter
const filteredEmployees = computed(() => {
  if (!searchKeyword.value) return employees.value
  return employees.value.filter(emp => 
    emp[searchType.value]?.toLowerCase().includes(searchKeyword.value.toLowerCase())
  )
})

// Fetch
const fetchEmployees = async () => {
  const data = await $fetch(`${config.public.apiBase}/employees`, {
    headers: { Authorization: `Bearer ${token.value}` }
  })
  employees.value = data
}

// Submit (Create/Update)
const handleSubmit = async () => {
  const url = isEditing.value 
    ? `${config.public.apiBase}/employees/${editId.value}`
    : `${config.public.apiBase}/employees`
  
  const method = isEditing.value ? 'PUT' : 'POST'

  try {
    await $fetch(url, {
      method, body: form, headers: { Authorization: `Bearer ${token.value}` }
    })
    alert('Sukses!')
    resetForm()
    fetchEmployees()
  } catch (e) { alert('Gagal menyimpan') }
}

const deleteEmployee = async (id) => {
  if(!confirm('Hapus pegawai ini?')) return
  await $fetch(`${config.public.apiBase}/employees/${id}`, {
    method: 'DELETE', headers: { Authorization: `Bearer ${token.value}` }
  })
  fetchEmployees()
}

const startEdit = (emp) => {
  isEditing.value = true; editId.value = emp.id
  form.nip = emp.nip; form.name = emp.name; form.position = emp.position
}

const resetForm = () => {
  isEditing.value = false; editId.value = null
  form.nip = ''; form.name = ''; form.position = ''
}

onMounted(() => fetchEmployees())
</script>