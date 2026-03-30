<template>
  <div>
    <h2>Daily Totals</h2>
    <input type="date" v-model="date" @change="fetch" />

    <p v-if="loading">Loading...</p>

    <div v-if="totals" class="totals">
      <div class="macro"><span>🔥</span><strong>{{ totals.calories ?? 0 }}</strong><small>kcal</small></div>
      <div class="macro"><span>🍞</span><strong>{{ totals.carbs ?? 0 }}g</strong><small>Carbs</small></div>
      <div class="macro"><span>🥩</span><strong>{{ totals.protein ?? 0 }}g</strong><small>Protein</small></div>
      <div class="macro"><span>🧈</span><strong>{{ totals.fat ?? 0 }}g</strong><small>Fat</small></div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const date    = ref(new Date().toISOString().split('T')[0])
const totals  = ref(null)
const loading = ref(false)

async function fetch() {
  loading.value = true
  const res = await axios.get(`/api/meals.php?date=${date.value}`)
  totals.value  = res.data
  loading.value = false
}

onMounted(fetch)
</script>

<style scoped>
h2 { margin-bottom: 1rem; }
input[type=date] { padding: 0.5rem; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 1rem; }
.totals { display: flex; gap: 1rem; justify-content: space-around; margin-top: 1rem; }
.macro { display: flex; flex-direction: column; align-items: center; background: white; padding: 1rem; border-radius: 12px; flex: 1; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.macro strong { font-size: 1.4rem; }
.macro small { color: #888; font-size: 0.8rem; }
</style>