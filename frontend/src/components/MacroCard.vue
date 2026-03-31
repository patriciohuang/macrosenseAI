<template>
  <div :class="[
    'flex flex-col items-center rounded-xl text-center relative',
    large  ? 'p-5 bg-gray-50' : '',
    small  ? 'p-2 bg-gray-50' : '',
    !large && !small ? 'p-4 bg-gray-50' : ''
  ]">
    <span :class="large ? 'text-3xl' : 'text-xl'">{{ emoji }}</span>
    <strong :class="['font-bold text-gray-800', large ? 'text-3xl' : small ? 'text-lg' : 'text-2xl']">
      {{ value }}
    </strong>
    <span class="text-gray-400 text-xs">{{ unit }}</span>
    <span class="text-gray-500 text-xs font-medium">{{ label }}</span>
    
    <!-- Progress bar -->
    <div v-if="showProgress && goal" class="w-full mt-2">
      <div class="w-full bg-gray-200 rounded-full h-2">
        <div 
          :class="[
            'h-2 rounded-full transition-all duration-300',
            progressPercentage >= 100 ? 'bg-red-500' : progressPercentage >= 80 ? 'bg-yellow-500' : 'bg-green-500'
          ]"
          :style="{ width: Math.min(progressPercentage, 100) + '%' }"
        ></div>
      </div>
      <span class="text-xs text-gray-500 mt-1">{{ Math.round(progressPercentage) }}% of goal</span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  emoji: String,
  value: Number,
  unit:  String,
  label: String,
  small: Boolean,
  large: Boolean,
  goal: Number,
  showProgress: Boolean
})

const progressPercentage = computed(() => {
  if (!props.goal || props.goal === 0) return 0
  return (props.value / props.goal) * 100
})
</script>