<template>
  <div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">Daily Totals</h1>

    <input
      type="date"
      v-model="date"
      @change="store.fetchDailyTotals(date)"
      class="input w-full" />

    <div v-if="store.loading" class="text-center text-gray-400 py-12">Loading...</div>

    <div v-else-if="store.dailyTotals" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
      <h2 class="font-semibold text-gray-600 mb-4">{{ formattedDate }}</h2>
      <div class="grid grid-cols-2 gap-4">
        <MacroCard label="Calories" :value="store.dailyTotals.calories ?? 0" unit="kcal" emoji="🔥" large />
        <MacroCard label="Carbs"    :value="store.dailyTotals.carbs    ?? 0" unit="g"    emoji="🍞" large />
        <MacroCard label="Protein"  :value="store.dailyTotals.protein  ?? 0" unit="g"    emoji="🥩" large />
        <MacroCard label="Fat"      :value="store.dailyTotals.fat      ?? 0" unit="g"    emoji="🧈" large />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useMealStore } from '../stores/meals'
import MacroCard from '../components/MacroCard.vue'

const store = useMealStore()
const date  = ref(new Date().toISOString().split('T')[0])

const formattedDate = computed(() =>
  new Date(date.value).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
)

onMounted(() => store.fetchDailyTotals(date.value))
</script>