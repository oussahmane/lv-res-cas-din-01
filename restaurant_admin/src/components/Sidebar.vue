<template>
  <aside
    :class="[ 
      'fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0',
      isOpen ? 'translate-x-0' : '-translate-x-full'
    ]"
  >
    <div class="h-full flex flex-col">
      <!-- Logo -->
      <div class="h-16 flex items-center px-6 border-b border-slate-100">
        <span class="text-xl font-bold text-primary flex items-center gap-2">
          <Utensils class="w-6 h-6" />
          PexilioAdmin
        </span>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <router-link
          v-for="item in menuItems"
          :key="item.name"
          :to="item.to"
          class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-colors"
          :class="[ 
            $route.name === item.routeName 
              ? 'bg-primary text-white' 
              : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
          ]"
        >
          <component :is="item.icon" class="w-5 h-5" />
          {{ item.name }}
        </router-link>
      </nav>

      <!-- Logout -->
      <div class="p-4 border-t border-slate-100">
        <button
          @click="handleLogout"
          class="flex items-center gap-3 w-full px-3 py-2 text-sm font-medium text-slate-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-colors"
        >
          <LogOut class="w-5 h-5" />
          {{ t.logout }}
        </button>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { 
  LayoutDashboard, 
  Layers, 
  ShoppingBag, 
  Clock, 
  Settings, 
  LogOut,
  Utensils
} from 'lucide-vue-next';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';
import t from '../utils/lang';

defineProps({
  isOpen: Boolean
});

const emit = defineEmits(['close']);

const authStore = useAuthStore();
const router = useRouter();

const menuItems = [
  { name: t.dashboard, routeName: 'dashboard', to: '/', icon: LayoutDashboard },
  { name: t.categories, routeName: 'categories', to: '/categories', icon: Layers },
  { name: t.products, routeName: 'products', to: '/products', icon: ShoppingBag },
  { name: t.orders, routeName: 'orders', to: '/orders', icon: Clock },
  { name: t.settings, routeName: 'settings', to: '/settings', icon: Settings },
];

const handleLogout = async () => {
  await authStore.logout();
  router.push({ name: 'login' });
};
</script>
