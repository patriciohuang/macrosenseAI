<template>
  <div class="goals-manager">
    <div class="goals-header">
      <h2>Daily Goals</h2>
      <button @click="toggleEditMode" class="edit-btn">
        {{ isEditing ? 'Cancel' : 'Edit Goals' }}
      </button>
    </div>

    <div v-if="goalStore.loading" class="loading">
      Loading goals...
    </div>

    <div v-else-if="goalStore.error" class="error">
      {{ goalStore.error }}
    </div>

    <div v-else>
      <!-- View Mode -->
      <div v-if="!isEditing" class="goals-display">
        <div class="goal-item">
          <span class="label">Calories:</span>
          <span class="value">{{ goalStore.goals.calories_goal }} kcal</span>
        </div>
        <div class="goal-item">
          <span class="label">Carbs:</span>
          <span class="value">{{ goalStore.goals.carbs_goal }}g</span>
        </div>
        <div class="goal-item">
          <span class="label">Protein:</span>
          <span class="value">{{ goalStore.goals.protein_goal }}g</span>
        </div>
        <div class="goal-item">
          <span class="label">Fat:</span>
          <span class="value">{{ goalStore.goals.fat_goal }}g</span>
        </div>
      </div>

      <!-- Edit Mode -->
      <form v-else @submit.prevent="saveGoals" class="goals-form">
        <div class="form-group">
          <label for="calories">Calories (kcal)</label>
          <input
            id="calories"
            v-model.number="formData.calories_goal"
            type="number"
            min="0"
            max="10000"
            required
          />
        </div>
        <div class="form-group">
          <label for="carbs">Carbs (g)</label>
          <input
            id="carbs"
            v-model.number="formData.carbs_goal"
            type="number"
            min="0"
            max="1000"
            required
          />
        </div>
        <div class="form-group">
          <label for="protein">Protein (g)</label>
          <input
            id="protein"
            v-model.number="formData.protein_goal"
            type="number"
            min="0"
            max="500"
            required
          />
        </div>
        <div class="form-group">
          <label for="fat">Fat (g)</label>
          <input
            id="fat"
            v-model.number="formData.fat_goal"
            type="number"
            min="0"
            max="500"
            required
          />
        </div>
        <div class="form-actions">
          <button type="submit" class="save-btn" :disabled="saving">
            {{ saving ? 'Saving...' : 'Save Goals' }}
          </button>
          <button type="button" @click="resetToDefaults" class="reset-btn">
            Reset to Defaults
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useGoalStore } from '../stores/goals'

const goalStore = useGoalStore()
const isEditing = ref(false)
const saving = ref(false)

const formData = ref({
  calories_goal: 2000,
  carbs_goal: 250,
  protein_goal: 50,
  fat_goal: 65
})

onMounted(() => {
  goalStore.fetchGoals()
})

watch(() => goalStore.goals, (newGoals) => {
  formData.value = { ...newGoals }
}, { immediate: true, deep: true })

function toggleEditMode() {
  isEditing.value = !isEditing.value
  if (!isEditing.value) {
    formData.value = { ...goalStore.goals }
  }
}

async function saveGoals() {
  saving.value = true
  try {
    await goalStore.updateGoals(formData.value)
    isEditing.value = false
  } catch (error) {
    console.error('Failed to save goals:', error)
  } finally {
    saving.value = false
  }
}

function resetToDefaults() {
  goalStore.resetToDefaults()
  formData.value = { ...goalStore.goals }
}
</script>

<style scoped>
.goals-manager {
  background: white;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  max-width: 400px;
  margin: 0 auto;
}

.goals-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.goals-header h2 {
  margin: 0;
  color: #2c3e50;
  font-size: 1.5rem;
}

.edit-btn {
  background: #3498db;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.9rem;
  transition: background-color 0.2s;
}

.edit-btn:hover {
  background: #2980b9;
}

.loading, .error {
  text-align: center;
  padding: 20px;
  color: #666;
}

.error {
  color: #e74c3c;
}

.goals-display {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.goal-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px;
  background: #f8f9fa;
  border-radius: 8px;
}

.goal-item .label {
  font-weight: 600;
  color: #495057;
}

.goal-item .value {
  font-weight: 500;
  color: #2c3e50;
}

.goals-form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-group label {
  font-weight: 600;
  color: #495057;
  font-size: 0.9rem;
}

.form-group input {
  padding: 10px 12px;
  border: 2px solid #e9ecef;
  border-radius: 6px;
  font-size: 1rem;
  transition: border-color 0.2s;
}

.form-group input:focus {
  outline: none;
  border-color: #3498db;
}

.form-actions {
  display: flex;
  gap: 12px;
  margin-top: 8px;
}

.save-btn, .reset-btn {
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.9rem;
  transition: background-color 0.2s;
}

.save-btn {
  background: #27ae60;
  color: white;
  flex: 1;
}

.save-btn:hover:not(:disabled) {
  background: #229954;
}

.save-btn:disabled {
  background: #95a5a6;
  cursor: not-allowed;
}

.reset-btn {
  background: #95a5a6;
  color: white;
}

.reset-btn:hover {
  background: #7f8c8d;
}
</style>
