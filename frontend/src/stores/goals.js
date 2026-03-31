import { defineStore } from 'pinia'
import { ref } from 'vue'
import axios from 'axios'

export const useGoalStore = defineStore('goals', () => {
    const goals = ref({
        calories_goal: 2000,
        carbs_goal: 250,
        protein_goal: 50,
        fat_goal: 65
    })
    const loading = ref(false)
    const error = ref(null)
    
    const getHeaders = () => ({
        'Authorization': `Bearer ${localStorage.getItem('token')}`
    })

    async function fetchGoals() {
        loading.value = true
        error.value = null
        try {
            const res = await axios.get('/api/goals', { headers: getHeaders() })
            console.log(res.data)
            goals.value = res.data
        } catch (e) {
            error.value = 'Failed to fetch goals'
        } finally {
            loading.value = false
        }
    }

    async function updateGoals(goalData) {
        loading.value = true
        error.value = null
        try {
            const res = await axios.put('/api/goals', goalData, { headers: getHeaders() })
            goals.value = res.data
            console.log('Updated goals:', res.data)
            return res.data
        } catch (e) {
            error.value = 'Failed to update goals'
            throw e
        } finally {
            loading.value = false
        }
    }

    async function createGoals(goalData) {
        loading.value = true
        error.value = null
        try {
            const res = await axios.post('/api/goals', goalData, { headers: getHeaders() })
            goals.value = res.data
            return res.data
        } catch (e) {
            error.value = 'Failed to create goals'
            throw e
        } finally {
            loading.value = false
        }
    }

    async function deleteGoals() {
        loading.value = true
        error.value = null
        try {
            await axios.delete('/api/goals', { headers: getHeaders() })
            goals.value = {
                calories_goal: 2000,
                carbs_goal: 250,
                protein_goal: 50,
                fat_goal: 65
            }
        } catch (e) {
            error.value = 'Failed to delete goals'
            throw e
        } finally {
            loading.value = false
        }
    }

    function resetToDefaults() {
        goals.value = {
            calories_goal: 2000,
            carbs_goal: 250,
            protein_goal: 50,
            fat_goal: 65
        }
    }

    return { goals, loading, error, fetchGoals, updateGoals, createGoals, deleteGoals, resetToDefaults }
})
