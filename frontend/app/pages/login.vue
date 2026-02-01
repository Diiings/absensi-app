<template>
    <div class="flex justify-between mb-8">
        <h1 class="text-2xl font-bold">Dashboard Admin</h1>
        <button @click="logout" class="bg-red-500 text-white px-4 py-2 rounded text-sm">Logout</button>
    </div>
  <div class="flex justify-center items-center h-screen bg-gray-100">
    <div class="bg-white p-8 rounded shadow-md w-96">
      <h1 class="text-2xl font-bold mb-6 text-center">Login Admin</h1>
      
      <form @submit.prevent="handleLogin">
        <div class="mb-4">
          <label class="block mb-1">Email</label>
          <input v-model="form.email" type="email" class="w-full border p-2 rounded" required />
        </div>
        <div class="mb-6">
          <label class="block mb-1">Password</label>
          <input v-model="form.password" type="password" class="w-full border p-2 rounded" required />
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
          Login
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
const config = useRuntimeConfig()
const router = useRouter()
const form = reactive({ email: 'admin@kantor.com', password: 'password123' })

const handleLogin = async () => {
  try {
    const response = await $fetch(`${config.public.apiBase}/login`, {
      method: 'POST',
      body: form
    })

    // Simpan token ke Cookie (agar tahan refresh)
    const token = useCookie('token')
    token.value = response.token

    alert('Login Berhasil!')
    router.push('/') // Redirect ke dashboard
  } catch (error) {
    alert('Login Gagal: Cek email/password')
  }
}
</script>