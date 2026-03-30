<template>
  <div :class="[
    'flex flex-col items-center rounded-xl text-center',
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
  </div>
</template>

<script setup>
defineProps({
  emoji: String,
  value: Number,
  unit:  String,
  label: String,
  small: Boolean,
  large: Boolean,
})
</script>