<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">Analyze Meal</h1>

        <div class="flex gap-2 bg-gray-100 p-1 rounded-xl">
            <button @click="mode = 'upload'"
                :class="mode === 'upload' ? 'bg-white shadow text-gray-800' : 'text-gray-500'"
                class="flex-1 py-2 rounded-lg text-sm font-medium transition-all">
                Upload
            </button>
            <button @click="startCamera" :class="mode === 'camera' ? 'bg-white shadow text-gray-800' : 'text-gray-500'"
                class="flex-1 py-2 rounded-lg text-sm font-medium transition-all">
                Camera
            </button>
        </div>

        <div v-if="mode === 'upload'"
            class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center cursor-pointer hover:border-green-400 transition-colors"
            @click="$refs.fileInput.click()">
            <p class="text-gray-400 text-sm">Click to select a food photo</p>
            <p class="text-gray-300 text-xs mt-2">Supported formats: JPG, JPEG, PNG (max 10MB)</p>
            <input ref="fileInput" type="file" accept=".jpg,.jpeg,.png" class="hidden" @change="onFileChange" />
        </div>

        <div v-if="mode === 'camera'" class="space-y-3">
            <video ref="video" autoplay playsinline class="w-full rounded-2xl bg-black"></video>
            <button @click="capturePhoto" class="btn-primary w-full">Capture</button>
            <canvas ref="canvas" class="hidden"></canvas>
        </div>

        <img v-if="preview" :src="preview" class="w-full rounded-2xl max-h-72 object-cover shadow-sm" />

        <button v-if="preview && !loading" @click="analyze" class="btn-primary w-full text-lg py-3">
            🔍 Analyze Meal
        </button>

        <div v-if="loading" class="bg-green-50 rounded-2xl p-6 text-center">
            <div class="animate-spin text-3xl mb-2">⏳</div>
            <p class="text-green-700 font-medium">Analyzing your meal...</p>
            <p class="text-green-500 text-sm">This may take up to 30 seconds</p>
        </div>

        <div v-if="result" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h2 class="font-bold text-gray-700 mb-4">Estimated Macros</h2>
            <div class="grid grid-cols-4 gap-3">
                <MacroCard label="Calories" :value="result.calories" unit="kcal" emoji="🔥" />
                <MacroCard label="Carbs" :value="result.carbs" unit="g" emoji="🍞" />
                <MacroCard label="Protein" :value="result.protein" unit="g" emoji="🥩" />
                <MacroCard label="Fat" :value="result.fat" unit="g" emoji="🧈" />
            </div>
        </div>

        <div v-if="error" class="bg-red-50 border border-red-200 rounded-2xl p-4 text-center">
            <p class="text-red-600 text-sm font-medium">{{ error }}</p>
        </div>
    </div>
</template>

<script setup>
import { ref, onBeforeUnmount, watch } from 'vue'
import { useMealStore } from '../stores/meals'
import MacroCard from '../components/MacroCard.vue'

const store      = useMealStore()
const mode       = ref('upload')
const preview    = ref(null)
const result     = ref(null)
const loading    = ref(false)
const error      = ref(null)
const video      = ref(null)
const canvas     = ref(null)

let activeStream = null
let fileObj      = null
let base64       = null

function stopCamera() {
  if (activeStream) {
    activeStream.getTracks().forEach(track => track.stop())
    activeStream = null
  }
  if (video.value) {
    video.value.srcObject = null
  }
}

async function startCamera() {
  mode.value = 'camera'
  try {
    activeStream = await navigator.mediaDevices.getUserMedia({ 
      video: { facingMode: 'environment' } // Prefer back camera on mobile
    })
    setTimeout(() => {
      if (video.value) video.value.srcObject = activeStream
    }, 50)
  } catch (err) {
    error.value = "Could not access camera. Please check permissions."
    mode.value = 'upload'
  }
}

function onFileChange(e) {
  stopCamera()
  fileObj = e.target.files[0]
  if (!fileObj) return
  
  const allowedExtensions = ['jpg', 'jpeg', 'png']
  const fileName = fileObj.name.toLowerCase()
  const fileExtension = fileName.split('.').pop()
  
  if (!allowedExtensions.includes(fileExtension)) {
    error.value = `Unsupported format: .${fileExtension.toUpperCase()}. Please use JPG, JPEG, or PNG.`
    e.target.value = ''
    return
  }
  
  const maxSize = 10 * 1024 * 1024
  if (fileObj.size > maxSize) {
    error.value = `File too large (${(fileObj.size / 1024 / 1024).toFixed(1)}MB). Please use a smaller image (max 10MB).`
    e.target.value = ''
    return
  }
  
  error.value = null
  
  preview.value = URL.createObjectURL(fileObj)
  base64 = null
  result.value = null
  mode.value = 'upload'
}

function capturePhoto() {
  const ctx = canvas.value.getContext('2d')
  canvas.value.width  = video.value.videoWidth
  canvas.value.height = video.value.videoHeight
  ctx.drawImage(video.value, 0, 0)
  
  base64 = canvas.value.toDataURL('image/jpeg', 0.5)
  preview.value = base64
  fileObj = null
  
  stopCamera()
  mode.value = 'upload'
}

watch(mode, (newMode) => {
  if (newMode === 'upload') {
    stopCamera()
  }
})

onBeforeUnmount(() => {
  stopCamera()
})

// Helper function to provide user-friendly error messages
function getUserFriendlyError(error) {
  const backendError = error.response?.data?.error || '';
  
  if (backendError.includes('network') || backendError.includes('ollama') || backendError.includes('resolve host')) {
    return 'AI service is temporarily unavailable. Please try again in a moment.';
  }
  
  if (backendError.includes('analysis failed') || backendError.includes('AI analysis failed')) {
    return 'Could not analyze this image. Please try a clearer photo of your food.';
  }
  
  if (backendError.includes('file') || backendError.includes('upload')) {
    return 'Image upload failed. Please check your file and try again.';
  }
  
  if (backendError.includes('validation') || backendError.includes('invalid')) {
    return 'Invalid image format. Please use a clear food photo (JPG, PNG, or WebP).';
  }
  
  if (backendError.includes('timeout')) {
    return 'Analysis took too long. Please try again with a smaller image.';
  }
  
  return 'Something went wrong while analyzing your meal. Please try again.';
}

async function analyze() {
    loading.value = true
    error.value = null
    result.value = null

    try {
        const form = new FormData()
        if (fileObj) {
            form.append('image', fileObj)
        } else {
            form.append('image_base64', base64)
        }
        result.value = await store.analyzeMeal(form)
    } catch (e) {
        const errorMessage = getUserFriendlyError(e);
        error.value = errorMessage;
    } finally {
        loading.value = false
    }
}
</script>