<template>
  <div class="flex min-h-screen bg-gray-100">
    
    <aside class="w-64 bg-gray-900 text-white shadow-xl z-20 overflow-y-auto">
      
      <div class="p-6 text-2xl font-bold border-b border-gray-700 flex items-center gap-2">
        <span>🏢</span> HR Admin
      </div>
      
      <nav class="p-4 space-y-2">
        <NuxtLink to="/" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-gray-800 transition" active-class="bg-blue-600 shadow-md">
          <span>🏠</span> Dashboard
        </NuxtLink>
        
        <NuxtLink to="/pegawai" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-gray-800 transition" active-class="bg-blue-600 shadow-md">
          <span>👥</span> Master Pegawai
        </NuxtLink>
        
        <NuxtLink to="/laporan" class="flex items-center gap-3 px-4 py-3 rounded hover:bg-gray-800 transition" active-class="bg-blue-600 shadow-md">
          <span>📊</span> Laporan Bulanan
        </NuxtLink>

        <div class="border-t border-gray-700 my-4"></div>

        <button @click="logout" class="w-full flex items-center gap-3 px-4 py-3 rounded text-red-400 hover:bg-red-500/10 hover:text-red-300 transition text-left">
          <span>🚪</span> Logout
        </button>
      </nav>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto h-screen">
      <slot /> 
    </main>
  </div>
</template>

<script setup>
const router = useRouter()
const token = useCookie('token')

const logout = async () => {
  // Opsional: Panggil API Logout backend jika perlu
  token.value = null
  router.push('/login')
}
</script>