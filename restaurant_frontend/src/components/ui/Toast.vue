<script setup>
import { ref, onMounted } from 'vue'
import { CheckCircle2, X } from 'lucide-vue-next'

const props = defineProps({
  message: String,
  type: { type: String, default: 'success' },
  duration: { type: Number, default: 3000 }
})

const emit = defineEmits(['close'])
const isVisible = ref(true)

onMounted(() => {
  setTimeout(() => {
    isVisible.value = false
    setTimeout(() => emit('close'), 300)
  }, props.duration)
})
</script>

<template>
  <transition
    enter-active-class="transform ease-out duration-300 transition"
    enter-from-class="translate-y-4 opacity-0 sm:translate-y-0 sm:translate-x-4"
    enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
    leave-active-class="transition ease-in duration-200"
    leave-from-class="opacity-100"
    leave-to-class="opacity-0"
  >
    <div v-if="isVisible" class="fixed bottom-6 right-6 z-[100] max-w-sm w-full bg-white dark:bg-gray-900 shadow-2xl rounded-2xl border border-gray-100 dark:border-gray-800 p-4 flex items-center gap-4">
      <div class="p-2 bg-green-100 text-green-600 rounded-xl">
        <CheckCircle2 class="w-5 h-5" />
      </div>
      <p class="flex-grow text-sm font-bold text-gray-900 dark:text-white">{{ message }}</p>
      <button @click="isVisible = false" class="text-gray-400 hover:text-gray-600 transition-colors">
        <X class="w-4 h-4" />
      </button>
    </div>
  </transition>
</template>
