<template>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-800">Meal History</h1>
            <div class="flex flex-wrap items-center gap-2">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search meal..."
                    class="input py-1 px-3 text-sm w-full sm:w-48"
                    @input="debounceSearch" />
                <input
                    v-model="filterDate"
                    type="date"
                    class="input py-1 px-2 text-sm w-auto"
                    @change="loadInitial" />
                <button
                    v-if="filterDate || searchQuery"
                    @click="clearFilters"
                    class="text-xs text-red-500 font-medium hover:underline">
                    Reset
                </button>
            </div>
        </div>

        <div v-if="store.loading && !isPaginating" class="text-center text-gray-400 py-12">
            <div class="animate-spin inline-block mb-2">⏳</div>
            <p>Loading your history...</p>
        </div>

        <div v-else-if="store.meals.length === 0" class="text-center text-gray-400 py-12">
            <p class="text-4xl mb-2">🔍</p>
            <p>No meals found. Try adjusting your filters!</p>
        </div>

        <div v-else class="space-y-3">
            <div
                v-for="meal in store.meals.filter(m => m !== null)"
                :key="meal.id"
                class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 hover:border-green-200 transition-colors">

                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-bold text-gray-800 capitalize">
                        {{ meal.meal_name || 'Unnamed Meal' }}
                    </h3>
                    <div class="flex gap-2">
                        <button @click="openEdit(meal)" class="text-xs text-blue-500 hover:underline">Edit</button>
                        <button @click="confirmDelete(meal.id)" class="text-xs text-red-400 hover:underline">Delete</button>
                    </div>
                </div>

                <p class="text-xs text-gray-400 mb-3">{{ formatDate(meal.eaten_at) }}</p>

                <div class="grid grid-cols-4 gap-2">
                    <MacroCard label="Calories" :value="meal.calories" unit="kcal" emoji="🔥" small />
                    <MacroCard label="Carbs"    :value="meal.carbs"    unit="g"    emoji="🍞" small />
                    <MacroCard label="Protein"  :value="meal.protein"  unit="g"    emoji="🥩" small />
                    <MacroCard label="Fat"      :value="meal.fat"      unit="g"    emoji="🧈" small />
                </div>
            </div>

            <button
                v-if="hasMore"
                @click="loadMore"
                class="w-full py-4 text-sm font-medium text-gray-500 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-all"
                :disabled="store.loading">
                {{ store.loading ? 'Loading more...' : 'Load More' }}
            </button>
        </div>

        <!-- Edit Modal -->
        <div v-if="editMeal" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 px-4">
            <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-xl">
                <h2 class="font-bold text-gray-800 mb-4">Edit Meal</h2>
                <div class="space-y-3">
                    <div>
                        <label class="label">Meal Name</label>
                        <input v-model="editForm.meal_name" type="text" class="input" />
                    </div>
                    <div v-for="key in ['calories','carbs','protein','fat']" :key="key">
                        <label class="label capitalize">{{ key }}</label>
                        <input v-model.number="editForm[key]" type="number" class="input" />
                    </div>
                </div>
                <div class="flex gap-2 mt-4">
                    <button @click="saveEdit"        class="btn-primary flex-1">Save</button>
                    <button @click="editMeal = null" class="btn-secondary flex-1">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useMealStore } from '../stores/meals'
import MacroCard from '../components/MacroCard.vue'

const store         = useMealStore()
const editMeal      = ref(null)
const editForm      = ref({})
const filterDate    = ref('')
const searchQuery   = ref('')
const currentOffset = ref(0)
const LIMIT         = 10
const hasMore       = ref(true)
const isPaginating  = ref(false)
let   searchTimeout = null

onMounted(() => loadInitial())

async function loadInitial() {
    currentOffset.value = 0
    isPaginating.value  = false
    hasMore.value       = true
    const results = await store.fetchMeals({
        date:   filterDate.value  || null,
        search: searchQuery.value || null,
        limit:  LIMIT,
        offset: 0
    })
    hasMore.value = results?.length === LIMIT
}

function debounceSearch() {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => loadInitial(), 500)
}

function clearFilters() {
    filterDate.value  = ''
    searchQuery.value = ''
    loadInitial()
}

async function loadMore() {
    isPaginating.value   = true
    currentOffset.value += LIMIT
    const results = await store.fetchMeals({
        date:   filterDate.value  || null,
        search: searchQuery.value || null,
        limit:  LIMIT,
        offset: currentOffset.value
    }, true) // true = append to existing list
    hasMore.value      = results?.length === LIMIT
    isPaginating.value = false
}

function formatDate(dt) {
    return new Date(dt).toLocaleString()
}

function openEdit(meal) {
    editMeal.value = meal
    editForm.value = {
        meal_name: meal.meal_name || '',
        calories:  meal.calories,
        carbs:     meal.carbs,
        protein:   meal.protein,
        fat:       meal.fat
    }
}

async function saveEdit() {
    await store.updateMeal(editMeal.value.id, editForm.value)
    editMeal.value = null
}

async function confirmDelete(id) {
    if (confirm('Delete this meal?')) {
        await store.deleteMeal(id)
    }
}
</script>