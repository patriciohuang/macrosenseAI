<template>
  <div class="min-h-screen bg-gray-50">
    <nav v-if="auth.isAuthenticated" class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-2xl mx-auto px-4 py-3 flex items-center justify-between">
        <span class="font-bold text-green-600 text-lg">🥗 MacroSense</span>
        <div class="flex gap-2">
          <RouterLink to="/analyze" class="nav-link">📸 Analyze</RouterLink>
          <RouterLink to="/history" class="nav-link">📋 History</RouterLink>
          <RouterLink to="/daily"   class="nav-link">📊 Daily</RouterLink>
          <RouterLink to="/goals"   class="nav-link">🎯 Goals</RouterLink>
        </div>
        <button @click="handleLogout" class="text-sm text-gray-500 hover:text-red-500">
          Logout
        </button>
      </div>
    </nav>
    <main class="max-w-2xl mx-auto px-4 py-6">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { RouterLink, RouterView, useRouter } from 'vue-router'
import { useAuthStore } from './stores/auth'

const auth   = useAuthStore()
const router = useRouter()

function handleLogout() {
  auth.logout()
  router.push('/login')
}
</script>

<style>
@reference "./style.css";

.nav-link {
  @apply px-3 py-1.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition-colors;
}
.nav-link.router-link-active {
  @apply bg-green-50 text-green-600;
}
</style>