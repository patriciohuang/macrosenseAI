<template>
  <div>
    <h2>Meal History</h2>
    <p v-if="loading">Loading...</p>
    <div v-for="meal in meals" :key="meal.id" class="meal-card">
      <div class="meal-date">{{ formatDate(meal.eaten_at) }}</div>
      <div class="macros">
        <span>🔥 {{ meal.calories }} kcal</span>
        <span>🍞 {{ meal.carbs }}g</span>
        <span>🥩 {{ meal.protein }}g</span>
        <span>🧈 {{ meal.fat }}g</span>
      </div>
    </div>
    <p v-if="!loading && meals.length === 0">No meals logged yet.</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const meals   = ref([])
const loading = ref(true)

onMounted(async () => {
  const res = await axios.get('/api/meals.php')
  meals.value = res.data
  loading.value = false
})

function formatDate(dt) {
  return new Date(dt).toLocaleString()
}
</script>

<style scoped>
h2 { margin-bottom: 1rem; }
.meal-card { background: white; border-radius: 12px; padding: 1rem; margin-bottom: 0.8rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.meal-date { font-size: 0.85rem; color: #888; margin-bottom: 0.5rem; }
.macros { display: flex; gap: 1rem; flex-wrap: wrap; }
</style>