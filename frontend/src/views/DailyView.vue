<template>
  <div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">Daily Totals</h1>

    <input
      type="date"
      v-model="date"
      @change="fetchData"
      class="input w-full" />

    <div v-if="store.loading || goalStore.loading" class="text-center text-gray-400 py-12">Loading...</div>

    <div v-else-if="store.dailyTotals" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
      <div class="flex justify-between items-center mb-4">
        <h2 class="font-semibold text-gray-600">{{ formattedDate }}</h2>
        <RouterLink 
          to="/goals" 
          class="text-sm text-blue-600 hover:text-blue-800 font-medium"
        >
          ⚙️ Manage Goals
        </RouterLink>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <MacroCard 
          label="Calories" 
          :value="store.dailyTotals.calories ?? 0" 
          unit="kcal" 
          emoji="🔥" 
          large 
          :goal="goalStore.goals.calories_goal"
          :showProgress="true"
        />
        <MacroCard 
          label="Carbs"    
          :value="store.dailyTotals.carbs    ?? 0" 
          unit="g"    
          emoji="🍞" 
          large 
          :goal="goalStore.goals.carbs_goal"
          :showProgress="true"
        />
        <MacroCard 
          label="Protein"  
          :value="store.dailyTotals.protein  ?? 0" 
          unit="g"    
          emoji="🥩" 
          large 
          :goal="goalStore.goals.protein_goal"
          :showProgress="true"
        />
        <MacroCard 
          label="Fat"      
          :value="store.dailyTotals.fat      ?? 0" 
          unit="g"    
          emoji="🧈" 
          large 
          :goal="goalStore.goals.fat_goal"
          :showProgress="true"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useMealStore } from '../stores/meals'
import { useGoalStore } from '../stores/goals'
import { RouterLink } from 'vue-router'
import MacroCard from '../components/MacroCard.vue'

const store = useMealStore()
const goalStore = useGoalStore()
const date  = ref(new Date().toISOString().split('T')[0])

const formattedDate = computed(() =>
  new Date(date.value).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
)

function fetchData() {
  store.fetchDailyTotals(date.value)
  goalStore.fetchGoals()
}

onMounted(() => fetchData())
</script>