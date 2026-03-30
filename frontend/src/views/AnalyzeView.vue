<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">Analyze Meal</h1>

        <!-- Upload / Camera toggle -->
        <div class="flex gap-2 bg-gray-100 p-1 rounded-xl">
            <button @click="mode = 'upload'"
                :class="mode === 'upload' ? 'bg-white shadow text-gray-800' : 'text-gray-500'"
                class="flex-1 py-2 rounded-lg text-sm font-medium transition-all">
                📁 Upload
            </button>
            <button @click="startCamera" :class="mode === 'camera' ? 'bg-white shadow text-gray-800' : 'text-gray-500'"
                class="flex-1 py-2 rounded-lg text-sm font-medium transition-all">
                📷 Camera
            </button>
        </div>

        <!-- Upload -->
        <div v-if="mode === 'upload'"
            class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center cursor-pointer hover:border-green-400 transition-colors"
            @click="$refs.fileInput.click()">
            <p class="text-gray-400 text-sm">Click to select a food photo</p>
            <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="onFileChange" />
        </div>

        <!-- Camera -->
        <div v-if="mode === 'camera'" class="space-y-3">
            <video ref="video" autoplay playsinline class="w-full rounded-2xl bg-black"></video>
            <button @click="capturePhoto" class="btn-primary w-full">📸 Capture</button>
            <canvas ref="canvas" class="hidden"></canvas>
        </div>

        <!-- Preview -->
        <img v-if="preview" :src="preview" class="w-full rounded-2xl max-h-72 object-cover shadow-sm" />

        <!-- Analyze button -->
        <button v-if="preview && !loading" @click="analyze" class="btn-primary w-full text-lg py-3">
            🔍 Analyze Meal
        </button>

        <!-- Loading -->
        <div v-if="loading" class="bg-green-50 rounded-2xl p-6 text-center">
            <div class="animate-spin text-3xl mb-2">⏳</div>
            <p class="text-green-700 font-medium">Analyzing your meal...</p>
            <p class="text-green-500 text-sm">This may take up to 30 seconds</p>
        </div>

        <!-- Result -->
        <div v-if="result" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h2 class="font-bold text-gray-700 mb-4">Estimated Macros</h2>
            <div class="grid grid-cols-4 gap-3">
                <MacroCard label="Calories" :value="result.calories" unit="kcal" emoji="🔥" />
                <MacroCard label="Carbs" :value="result.carbs" unit="g" emoji="🍞" />
                <MacroCard label="Protein" :value="result.protein" unit="g" emoji="🥩" />
                <MacroCard label="Fat" :value="result.fat" unit="g" emoji="🧈" />
            </div>
        </div>

        <p v-if="error" class="text-red-500 text-sm text-center">{{ error }}</p>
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

let activeStream = null // Track the camera stream globally in this component
let fileObj      = null
let base64       = null

// 1. Function to stop the camera properly
function stopCamera() {
  if (activeStream) {
    activeStream.getTracks().forEach(track => track.stop())
    activeStream = null
  }
  if (video.value) {
    video.value.srcObject = null
  }
}

// 2. Start Camera and save the stream
async function startCamera() {
  mode.value = 'camera'
  try {
    activeStream = await navigator.mediaDevices.getUserMedia({ 
      video: { facingMode: 'environment' } // Prefer back camera on mobile
    })
    // Give Vue a "tick" to render the video element if it was hidden
    setTimeout(() => {
      if (video.value) video.value.srcObject = activeStream
    }, 50)
  } catch (err) {
    error.value = "Could not access camera. Please check permissions."
    mode.value = 'upload'
  }
}

function onFileChange(e) {
  stopCamera() // Ensure camera is off if they switch to file upload
  fileObj = e.target.files[0]
  if (!fileObj) return
  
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
  
  base64 = canvas.value.toDataURL('image/jpeg', 0.5) // 0.8 compression helps speed
  preview.value = base64
  fileObj = null
  
  stopCamera() // Turn off the hardware
  mode.value = 'upload'
}

// 3. Watch for mode changes to 'upload' and kill camera
watch(mode, (newMode) => {
  if (newMode === 'upload') {
    stopCamera()
  }
})

// 4. Kill camera if user navigates away from the page
onBeforeUnmount(() => {
  stopCamera()
})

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
        console.log(result.value)
    } catch (e) {
    console.error("DEBUG ERROR:", e); // This will show you the status code (401, 500, etc.)
    console.log("Error Response Data:", e.response?.data); // This shows the PHP error message
    error.value = 'Analysis failed: ' + (e.response?.data?.error || 'Unknown error');
}finally {
        loading.value = false
    }
}
</script>