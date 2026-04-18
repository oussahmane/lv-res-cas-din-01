<template>
  <Teleport to="body">
    <div class="fixed bottom-6 right-6 z-[100] flex flex-col gap-3">
      <transition-group
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="translate-y-10 opacity-0 scale-95"
        enter-to-class="translate-y-0 opacity-100 scale-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="opacity-100 scale-100"
        leave-to-class="opacity-0 scale-95"
      >
        <div 
          v-for="toast in toasts" 
          :key="toast.id"
          class="flex items-center gap-3 px-4 py-3 rounded-2xl shadow-2xl border min-w-[300px] bg-white group"
          :class="[
            toast.type === 'success' ? 'border-emerald-100' : 
            toast.type === 'error' ? 'border-red-100' : 'border-slate-100'
          ]"
        >
          <div :class="[
            'p-2 rounded-xl bg-opacity-10',
            toast.type === 'success' ? 'bg-emerald-500 text-emerald-600' : 
            toast.type === 'error' ? 'bg-red-500 text-red-600' : 'bg-primary text-primary'
          ]">
            <CheckCircle v-if="toast.type === 'success'" class="w-5 h-5" />
            <AlertCircle v-else-if="toast.type === 'error'" class="w-5 h-5" />
            <Info v-else class="w-5 h-5" />
          </div>
          
          <div class="flex-1">
            <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest">{{ toast.title || t.notification }}</h4>
            <p class="text-sm text-slate-500 font-medium leading-tight mt-0.5">{{ toast.message }}</p>
          </div>

          <button @click="remove(toast.id)" class="p-1.5 rounded-lg text-slate-300 hover:bg-slate-50 hover:text-slate-600 transition-colors">
            <X class="w-4 h-4" />
          </button>
        </div>
      </transition-group>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, onUnmounted } from 'vue';
import { CheckCircle, AlertCircle, Info, X } from 'lucide-vue-next';
import t from '../utils/lang';

const toasts = ref([]);
let counter = 0;

const add = (toast) => {
  const id = ++counter;
  const newToast = { id, ...toast };
  toasts.value.push(newToast);

  if (toast.duration !== 0) {
    setTimeout(() => remove(id), toast.duration || 5000);
  }
};

const remove = (id) => {
  const index = toasts.value.findIndex(t => t.id === id);
  if (index !== -1) {
    toasts.value.splice(index, 1);
  }
};

// Global event bus or store would be better, but for this demo:
window.notify = add;

onUnmounted(() => {
  delete window.notify;
});
</script>
