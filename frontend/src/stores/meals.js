import { defineStore } from 'pinia'
import { ref } from 'vue'
import axios from 'axios'

export const useMealStore = defineStore('meals', () => {
    const meals = ref([])
    const dailyTotals = ref(null)
    const loading = ref(false)
    const error = ref(null)
    const getHeaders = () => ({
        'Authorization': `Bearer ${localStorage.getItem('token')}`
    })

    async function fetchMeals(filters = {}, append = false) {
        loading.value = true
        error.value = null
        try {
            const params = new URLSearchParams()
            if (filters.date) params.append('date', filters.date)
            if (filters.search) params.append('search', filters.search)
            if (filters.limit) params.append('limit', filters.limit)
            if (filters.offset) params.append('offset', filters.offset)

            const res = await axios.get(`/api/meals?${params.toString()}`, { headers: getHeaders() })

            if (append) {
                meals.value = [...meals.value, ...res.data].filter(m => m !== null)
            } else {
                meals.value = res.data.filter(m => m !== null)
            }
            return res.data
        } catch (e) {
            error.value = 'Failed to fetch meals'
        } finally {
            loading.value = false
        }
    }

    async function fetchDailyTotals(date) {
        loading.value = true
        error.value = null
        try {
            const res = await axios.get(`/api/meals?date=${date}`, { headers: getHeaders() })
            dailyTotals.value = res.data
        } catch (e) {
            error.value = 'Failed to fetch daily totals'
        } finally {
            loading.value = false
        }
    }

    async function analyzeMeal(formData) {
        loading.value = true
        error.value = null
        try {
            const res = await axios.post('/api/meals', formData, { headers: getHeaders() })
            console.log("Full Response:", res);
            meals.value.unshift(res.data)
            return res.data
        } catch (e) {
            error.value = 'Failed to analyze meal'
            throw e
        } finally {
            loading.value = false
        }
    }

    async function updateMeal(id, data) {
        try {
            const res = await axios.put(`/api/meals/${id}`, data, { headers: getHeaders() })
            const idx = meals.value.findIndex(m => m.id === id)
            if (idx !== -1) meals.value[idx] = res.data
            return res.data
        } catch (e) {
            error.value = 'Failed to update meal'
            throw e
        }
    }

    async function deleteMeal(id) {
        try {
            await axios.delete(`/api/meals/${id}`, { headers: getHeaders() })
            meals.value = meals.value.filter(m => m.id !== id)
        } catch (e) {
            error.value = 'Failed to delete meal'
            throw e
        }
    }

    return { meals, dailyTotals, loading, error, fetchMeals, fetchDailyTotals, analyzeMeal, updateMeal, deleteMeal }
})