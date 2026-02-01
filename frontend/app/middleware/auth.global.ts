export default defineNuxtRouteMiddleware((to, from) => {
  const token = useCookie('token')

  // Jika user mau ke halaman login, tapi sudah punya token -> lempar ke home
  if (token.value && to.path === '/login') {
    return navigateTo('/')
  }

  // Jika user mau ke halaman lain (bukan login), tapi TIDAK punya token -> lempar ke login
  if (!token.value && to.path !== '/login') {
    return navigateTo('/login')
  }
})