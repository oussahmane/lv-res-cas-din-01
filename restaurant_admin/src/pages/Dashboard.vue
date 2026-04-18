<template>
  <div class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <!-- Top Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <Card v-for="stat in stats" :key="stat.label" class="group hover:translate-y-[-4px] transition-transform duration-300 ring-1 ring-slate-100">
        <div class="flex items-center gap-4">
          <div :class="['p-3 rounded-2xl bg-opacity-10', stat.colorClass]">
            <component :is="stat.icon" :class="['w-8 h-8', stat.textColorClass]" />
          </div>
          <div>
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest">{{ stat.label }}</p>
            <h4 class="text-3xl font-extrabold text-slate-900 mt-1">{{ stat.value }}</h4>
            <div class="flex items-center gap-1 mt-2">
              <TrendingUp v-if="stat.trend > 0" class="w-3.h-3 text-emerald-500" />
              <TrendingDown v-else class="w-3 h-3 text-red-500" />
              <span :class="['text-xs font-bold', stat.trend > 0 ? 'text-emerald-500' : 'text-red-500']">
                {{ Math.abs(stat.trend) }}%
              </span>
              <span class="text-xs text-slate-400 font-medium">{{ t.vs_last_month }}</span>
            </div>
          </div>
        </div>
      </Card>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Recent Orders Table -->
      <Card :title="t.recent_orders" :subtitle="t.recent_orders_sub">
        <template #header-right>
          <router-link to="/orders" class="text-sm font-semibold text-primary hover:text-orange-600 transition-colors">{{ t.view_all }}</router-link>
        </template>
        <div class="overflow-x-auto -mx-5 -mb-5">
          <table class="w-full text-left">
            <thead>
              <tr class="bg-slate-50/50 border-y border-slate-100">
                <th class="px-5 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">ID</th>
                <th class="px-5 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">{{ t.customer }}</th>
                <th class="px-5 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Total</th>
                <th class="px-5 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">{{ t.status }}</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <tr v-for="order in recentOrders" :key="order.id" class="group hover:bg-slate-50/80 transition-colors">
                <td class="px-5 py-4 text-sm font-bold text-slate-900">#{{ order.id }}</td>
                <td class="px-5 py-4">
                  <div class="flex flex-col">
                    <span class="text-sm font-semibold text-slate-800">{{ order.customer?.name || order.customer_name || 'N/A' }}</span>
                    <span class="text-xs text-slate-400">{{ order.customer?.phone || order.phone || 'N/A' }}</span>
                  </div>
                </td>
                <td class="px-5 py-4 text-sm font-extrabold text-slate-900">{{ order.total_price }} {{ t.currency }}</td>
                <td class="px-5 py-4">
                  <span :class="['px-2 py-1 text-[10px] font-extrabold uppercase tracking-widest rounded-full ring-1', getStatusClass(order.status)]">
                    {{ t[order.status?.toLowerCase()] || order.status }}
                  </span>
                </td>
              </tr>
              <tr v-if="recentOrders.length === 0">
                <td colspan="4" class="px-5 py-12 text-center text-slate-400 font-medium italic">{{ t.no_recent_orders }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </Card>

      <!-- Category Popularity / Quick Links -->
      <Card :title="t.quick_actions" :subtitle="t.quick_actions_sub">
        <div class="grid grid-cols-2 gap-4">
          <router-link to="/products" class="p-4 bg-orange-50/50 border border-orange-100 rounded-xl hover:bg-orange-100/50 transition-colors group">
            <div class="p-2 w-10 h-10 bg-orange-100 text-orange-600 rounded-lg group-hover:scale-110 transition-transform">
              <ShoppingBag class="w-6 h-6" />
            </div>
            <p class="mt-3 text-sm font-bold text-slate-900">{{ t.add_product }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ t.add_product_sub }}</p>
          </router-link>

          <router-link to="/categories" class="p-4 bg-sky-50/50 border border-sky-100 rounded-xl hover:bg-sky-100/50 transition-colors group">
            <div class="p-2 w-10 h-10 bg-sky-100 text-sky-600 rounded-lg group-hover:scale-110 transition-transform">
              <Layers class="w-6 h-6" />
            </div>
            <p class="mt-3 text-sm font-bold text-slate-900">{{ t.categories }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ t.categories_sub }}</p>
          </router-link>

          <div class="p-4 bg-emerald-50/50 border border-emerald-100 rounded-xl hover:bg-emerald-100/50 transition-colors cursor-pointer group">
            <div class="p-2 w-10 h-10 bg-emerald-100 text-emerald-600 rounded-lg group-hover:scale-110 transition-transform">
              <Download class="w-6 h-6" />
            </div>
            <p class="mt-3 text-sm font-bold text-slate-900">{{ t.export_csv }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ t.export_csv_sub }}</p>
          </div>

          <div class="p-4 bg-purple-50/50 border border-purple-100 rounded-xl hover:bg-purple-100/50 transition-colors cursor-pointer group">
            <div class="p-2 w-10 h-10 bg-purple-100 text-purple-600 rounded-lg group-hover:scale-110 transition-transform">
              <Settings class="w-6 h-6" />
            </div>
            <p class="mt-3 text-sm font-bold text-slate-900">{{ t.settings }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ t.app_settings_sub }}</p>
          </div>
        </div>
      </Card>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { 
  TrendingUp, 
  TrendingDown, 
  DollarSign, 
  ShoppingBag, 
  Clock, 
  Layers, 
  Download, 
  Settings,
  Utensils
} from 'lucide-vue-next';
import Card from '../components/Card.vue';
import client from '../api/client';
import t from '../utils/lang';

const stats = ref([
  { label: t.total_revenue, value: '0.00 ' + t.currency, trend: 12.5, icon: DollarSign, colorClass: 'bg-emerald-500', textColorClass: 'text-emerald-500' },
  { label: t.new_orders, value: '0', trend: 8.2, icon: Clock, colorClass: 'bg-primary', textColorClass: 'text-primary' },
  { label: t.total_products, value: '0', trend: -2.4, icon: ShoppingBag, colorClass: 'bg-sky-500', textColorClass: 'text-sky-500' },
]);

const recentOrders = ref([]);

const getStatusClass = (status) => {
  switch (status?.toLowerCase()) {
    case 'completed': return 'bg-emerald-50 text-emerald-600 ring-emerald-200';
    case 'delivering': return 'bg-sky-50 text-sky-600 ring-sky-200';
    case 'preparing': return 'bg-orange-50 text-orange-600 ring-orange-200';
    case 'pending': return 'bg-amber-50 text-amber-600 ring-amber-200';
    default: return 'bg-slate-50 text-slate-600 ring-slate-200';
  }
};

const fetchData = async () => {
  try {
    const ordersRes = await client.get('/admin/orders?limit=5');
    recentOrders.value = ordersRes.data.data || [];
    
    // In a real app, you'd fetch stats from a dedicated endpoint.
    // For now, we update some mock values if data exists.
    if (recentOrders.value.length > 0) {
      stats.value[0].value = recentOrders.value.reduce((acc, curr) => acc + parseFloat(curr.total_price), 0).toFixed(2) + ' ' + t.currency;
      stats.value[1].value = recentOrders.value.length.toString();
    }
  } catch (err) {
    console.error('Failed to fetch dashboard data', err);
  }
};

onMounted(fetchData);
</script>
