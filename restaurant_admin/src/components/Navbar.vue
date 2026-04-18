<template>
  <nav class="h-16 flex items-center justify-between px-4 sm:px-6 bg-white border-b border-slate-200 sticky top-0 z-40">
    <!-- Menu Toggle (Mobile) -->
    <button 
      @click="$emit('toggle')"
      class="p-2 -ml-2 rounded-lg text-slate-500 hover:bg-slate-100 lg:hidden focus:outline-none"
    >
      <Menu class="w-6 h-6" />
    </button>

    <!-- Page Title -->
    <h1 class="text-sm font-semibold text-slate-800 uppercase tracking-wider">
      {{ pageTitle }}
    </h1>

    <!-- Right Side -->
    <div class="flex items-center gap-4">
      <div v-if="authStore.user" class="hidden sm:flex flex-col items-end">
        <span class="text-sm font-medium text-slate-900">{{ authStore.user.name }}</span>
        <span class="text-xs text-slate-500 capitalize">{{ authStore.user.role === 'admin' ? 'Administrateur' : authStore.user.role }}</span>
      </div>
      
      <!-- Profile Picture -->
      <button class="flex items-center justify-center h-9 w-9 rounded-full bg-slate-100 border border-slate-200 overflow-hidden hover:ring-2 hover:ring-primary/20 transition-all">
        <User class="w-5 h-5 text-slate-500" />
      </button>
    </div>
  </nav>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { Menu, User } from 'lucide-vue-next';
import { useAuthStore } from '../stores/auth';
import t from '../utils/lang';

const authStore = useAuthStore();
const route = useRoute();
const emit = defineEmits(['toggle']);

const pageTitle = computed(() => {
  const name = route.name;
  if (!name) return t.dashboard;
  // Map route names to lang keys
  const key = name.toString().toLowerCase();
  return t[key] || name;
});
</script>
