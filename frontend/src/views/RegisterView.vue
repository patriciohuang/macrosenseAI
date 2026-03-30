<template>
  <div class="min-h-[80vh] flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 w-full max-w-md">
      <h1 class="text-2xl font-bold text-gray-800 mb-1">Create account</h1>
      <p class="text-gray-500 text-sm mb-6">Start tracking your nutrition</p>

      <form @submit.prevent="handleRegister" class="space-y-4">
        <div>
          <label class="label">Name</label>
          <input v-model="form.name" autocomplete="off" type="text" class="input" placeholder="Name" required />
        </div>
        <div>
          <label class="label">Email</label>
          <input v-model="form.email" autocomplete="off" type="email" class="input" placeholder="you@example.com" required />
        </div>
        <div>
          <label class="label">Password</label>
          <input v-model="form.password" autocomplete="off" type="password" class="input" placeholder="••••••••" required />
        </div>

        <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>

        <button type="submit" class="btn-primary w-full" :disabled="loading">
          {{ loading ? 'Creating account...' : 'Register' }}
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-4">
        Already have an account?
        <RouterLink to="/login" class="text-green-600 font-medium">Log in</RouterLink>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import axios from 'axios'
import { useAuthStore } from '../stores/auth'

const auth    = useAuthStore()
const router  = useRouter()
const loading = ref(false)
const error   = ref(null)
const form    = ref({ name: '', email: '', password: '' })

async function handleRegister() {
  loading.value = true
  error.value   = null
  try {
    const res = await axios.post('/api/auth/register', form.value)
    auth.setAuth(res.data.user, res.data.token)
    router.push('/analyze')
  } catch (e) {
    error.value = e.response?.data?.error || 'Registration failed'
  } finally {
    loading.value = false
  }
}
</script>