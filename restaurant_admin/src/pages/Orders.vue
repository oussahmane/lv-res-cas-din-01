<template>
  <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ t.orders_title }}</h2>
        <p class="text-sm text-slate-500 font-medium tracking-tight">{{ t.orders_sub_title }}</p>
      </div>
      <Button variant="secondary" @click="fetchOrders">
        <template #icon-left><RefreshCw :class="['w-4 h-4', loading ? 'animate-spin' : '']" /></template>
        {{ t.refresh }}
      </Button>
    </div>

    <!-- Filters -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="md:col-span-1">
        <Input 
          v-model="search"
          :placeholder="t.search_customer"
          class-name="shadow-sm"
        >
          <template #icon><Search class="w-5 h-5 text-slate-400" /></template>
        </Input>
      </div>
      <div>
        <select 
          v-model="filterStatus"
          class="w-full h-[42px] px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm font-bold uppercase tracking-widest text-[10px]"
        >
          <option value="">{{ t.all_statuses }}</option>
          <option value="pending">{{ t.pending }}</option>
          <option value="preparing">{{ t.preparing }}</option>
          <option value="ready">{{ t.ready }}</option>
          <option value="delivered">{{ t.delivered }}</option>
          <option value="cancelled">{{ t.cancelled }}</option>
        </select>
      </div>
    </div>

    <!-- Orders Table -->
    <Card no-padding class="overflow-hidden">
      <div v-if="loading" class="p-12 flex flex-col items-center justify-center gap-4 text-slate-400">
        <Loader2 class="w-10 h-10 animate-spin text-primary" />
        <span class="font-medium">{{ t.loading }}</span>
      </div>

      <div v-else-if="filteredOrders.length === 0" class="p-20 text-center space-y-4">
        <div class="inline-flex p-4 rounded-full bg-slate-50 text-slate-300">
          <Clock class="w-12 h-12" />
        </div>
        <p class="text-lg font-bold text-slate-400">No matching orders found.</p>
      </div>

      <div v-else class="overflow-x-auto text-sm">
        <table class="w-full text-left">
          <thead>
            <tr class="bg-slate-50/50 border-y border-slate-100">
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">ID</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">{{ t.customer_info }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">{{ t.address }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">{{ t.total_cost }}</th>
              <th class="px-3 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">{{ t.current_status }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">{{ t.progress }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 italic">
            <tr v-for="order in filteredOrders" :key="order.id" class="group hover:bg-slate-50/80 transition-colors not-italic">
              <td class="px-6 py-4 text-sm font-extrabold text-slate-400 group-hover:text-slate-900 transition-colors">#{{ order.id }}</td>
              <td class="px-6 py-4">
                <div class="flex flex-col">
                  <span class="text-sm font-extrabold text-slate-900 capitalize">{{ order.customer?.name || order.customer_name || 'N/A' }}</span>
                  <span class="text-xs text-slate-500 font-medium">{{ order.customer?.phone || order.phone || 'N/A' }}</span>
                </div>
              </td>
              <td class="px-6 py-4 max-w-[200px]">
                <p class="text-xs text-slate-600 truncate font-medium">
                  {{ order.address || (order.latitude && order.longitude ? `${order.latitude.toFixed(4)}, ${order.longitude.toFixed(4)}` : 'N/A') }}
                </p>
              </td>
              <td class="px-6 py-4 text-sm font-extrabold text-slate-900 whitespace-nowrap">{{ parseFloat(order.total_price).toFixed(2) }} {{ t.currency }}</td>
              <td class="px-3 py-4">
                <span :class="['px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest rounded-full ring-1 shadow-xs transition-shadow duration-300', getStatusClass(order.status)]">
                  {{ t[order.status?.toLowerCase()] || order.status }}
                </span>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <Button 
                    v-if="order.status !== 'delivered' && order.status !== 'cancelled'"
                    variant="ghost" 
                    size="sm"
                    @click.stop="updateStatus(order)"
                    :loading="updating === order.id"
                    class-name="text-xs font-extrabold text-primary hover:bg-primary/5 px-2 py-1 h-auto capitalize"
                  >
                    {{ t.advance_to }} {{ t[getNextStatus(order.status)?.toLowerCase()] }}
                  </Button>
                  <button @click="viewDetails(order)" class="p-2 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-900 transition-all">
                    <ChevronRight class="w-5 h-5 transition-transform group-hover:translate-x-1" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </Card>

    <!-- Order Detail Modal -->
    <Modal 
      :show="showDetailModal" 
      :title="t.order_details" 
      size="lg"
      @close="showDetailModal = false"
    >
      <div v-if="selectedOrder" class="space-y-8">
        <!-- Customer Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-2xl ring-1 ring-slate-100">
          <div>
            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">{{ t.customer }}</p>
            <p class="text-base font-extrabold text-slate-900 capitalize">{{ selectedOrder.customer?.name || selectedOrder.customer_name || 'N/A' }}</p>
          </div>
          <div>
            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">{{ t.contact }}</p>
            <p class="text-base font-extrabold text-slate-900">{{ selectedOrder.customer?.phone || selectedOrder.phone || 'N/A' }}</p>
          </div>
          
          <div v-if="selectedOrder.address || (selectedOrder.latitude && selectedOrder.longitude)" class="col-span-1 md:col-span-2 border-t border-slate-200 pt-4 mt-2">
            <div class="flex items-start justify-between">
              <div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">{{ t.address }}</p>
                <p class="text-sm font-bold text-slate-800">{{ selectedOrder.address || (selectedOrder.latitude ? 'Coordonnées GPS' : 'N/A') }}</p>
                <p v-if="selectedOrder.latitude && selectedOrder.longitude" class="text-[10px] text-slate-400 font-mono mt-1">
                  {{ selectedOrder.latitude.toFixed(6) }}, {{ selectedOrder.longitude.toFixed(6) }}
                </p>
              </div>
              <Button 
                v-if="selectedOrder.latitude && selectedOrder.longitude"
                variant="outline" 
                size="sm"
                @click="showMapModal = true"
                class-name="ml-4 flex-shrink-0"
              >
                <template #icon-left><MapPin class="w-4 h-4" /></template>
                {{ t.view_on_map }}
              </Button>
            </div>
          </div>

          <div class="col-span-1 md:col-span-2">
            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">{{ t.status_history }}</p>
            <div class="flex items-center gap-1.5 mt-2 flex-wrap">
              <span 
                v-for="(s, i) in statuses" 
                :key="s" 
                class="flex items-center gap-1.5 transition-all"
              >
                <div 
                  :class="[
                    'h-2 w-2 rounded-full ring-2 ring-offset-2', 
                    isPastOrCurrent(selectedOrder.status, s) ? 'bg-primary ring-primary/20' : 'bg-slate-200'
                  ]"
                ></div>
                <span class="text-[10px] font-bold uppercase tracking-widest" :class="isPastOrCurrent(selectedOrder.status, s) ? 'text-primary' : 'text-slate-300'">{{ t[s.toLowerCase()] }}</span>
                <ChevronRight v-if="i < statuses.length - 1" class="w-3 h-3 text-slate-200" />
              </span>
            </div>
          </div>
        </div>

        <!-- Items -->
        <div class="space-y-4">
          <p class="text-xs font-extrabold text-slate-900 uppercase tracking-widest border-l-4 border-primary pl-3">{{ t.order_items }}</p>
          <div class="divide-y divide-slate-100 border-t border-slate-100">
            <div v-for="item in selectedOrder.items" :key="item.id" class="py-4 flex items-center justify-between group">
              <div class="flex items-center gap-4">
                <div class="h-10 w-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 font-bold group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                  {{ item.quantity }}x
                </div>
                <div>
                  <p class="text-sm font-extrabold text-slate-900">{{ item.product_name || item.product?.name || 'Produit inconnu' }}</p>
                  <p class="text-xs text-slate-500 font-medium">{{ parseFloat(item.price).toFixed(2) }} {{ t.currency }} {{ t.each }}</p>
                </div>
              </div>
              <p class="text-sm font-extrabold text-slate-900">{{ (parseFloat(item.price) * item.quantity).toFixed(2) }} {{ t.currency }}</p>
            </div>
          </div>
        </div>

        <!-- Total -->
        <div class="flex justify-between items-end pt-4 border-t border-slate-200">
          <p class="text-xs font-extrabold text-slate-500 uppercase tracking-widest">{{ t.grand_total }}</p>
          <p class="text-3xl font-black text-slate-900 tracking-tighter">{{ parseFloat(selectedOrder.total_price).toFixed(2) }} {{ t.currency }}</p>
        </div>
      </div>
      <template #footer>
        <div class="flex gap-3">
          <Button variant="secondary" @click="showDetailModal = false">{{ t.close }}</Button>
          <Button 
            v-if="selectedOrder && selectedOrder.status !== 'delivered' && selectedOrder.status !== 'cancelled'"
            variant="primary" 
            @click="updateStatus(selectedOrder)"
            :loading="updating === selectedOrder.id"
          >
            {{ t.advance_to }} {{ t[getNextStatus(selectedOrder.status)?.toLowerCase()] }}
          </Button>
        </div>
      </template>
    </Modal>

    <!-- Map Modal -->
    <Modal
      :show="showMapModal"
      :title="t.map_title"
      size="xl"
      @close="showMapModal = false"
    >
      <div v-if="selectedOrder && selectedOrder.latitude && selectedOrder.longitude" class="space-y-4">
        <div class="flex items-center gap-3 text-slate-600 mb-2">
          <div class="p-2 rounded-full bg-primary/10 text-primary">
            <MapPin class="w-5 h-5" />
          </div>
          <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ t.delivery_location }}</p>
            <p class="text-base font-extrabold text-slate-900">{{ selectedOrder.address || 'Localisation GPS' }}</p>
          </div>
        </div>
        <MapComponent 
          :lat="selectedOrder.latitude" 
          :lng="selectedOrder.longitude" 
          :address="selectedOrder.address"
        />
      </div>
      <template #footer>
        <Button variant="secondary" @click="showMapModal = false">{{ t.close }}</Button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { RefreshCw, Search, Loader2, Clock, ChevronRight, MapPin } from 'lucide-vue-next';
import client from '../api/client';
import Button from '../components/Button.vue';
import Input from '../components/Input.vue';
import Card from '../components/Card.vue';
import Modal from '../components/Modal.vue';
import MapComponent from '../components/MapComponent.vue';
import t from '../utils/lang';

const orders = ref([]);
const loading = ref(false);
const updating = ref(null);
const search = ref('');
const filterStatus = ref('');
const showDetailModal = ref(false);
const showMapModal = ref(false);
const selectedOrder = ref(null);

const statuses = ['pending', 'preparing', 'ready', 'delivered'];

const filteredOrders = computed(() => {
  return orders.value.filter(o => {
    const customerName = o?.customer?.name || o?.customer_name || '';
    const matchesSearch = customerName.toLowerCase().includes(search.value.toLowerCase());
    const matchesStatus = !filterStatus.value || o?.status === filterStatus.value;
    return matchesSearch && matchesStatus;
  });
});

const fetchOrders = async () => {
  loading.value = true;
  try {
    const res = await client.get('/admin/orders');
    orders.value = res.data.data || res.data;
  } catch (err) {
    console.error('Fetch failed', err);
  } finally {
    loading.value = false;
  }
};

const getStatusClass = (status) => {
  const s = status?.toLowerCase() || '';
  switch (s) {
    case 'delivered': return 'bg-emerald-50 text-emerald-600 ring-emerald-100';
    case 'ready': return 'bg-sky-50 text-sky-600 ring-sky-100';
    case 'preparing': return 'bg-orange-50 text-orange-600 ring-orange-200';
    case 'pending': return 'bg-amber-50 text-amber-600 ring-amber-200';
    case 'cancelled': return 'bg-red-50 text-red-600 ring-red-100';
    default: return 'bg-slate-50 text-slate-600 ring-slate-100';
  }
};

const getNextStatus = (current) => {
  if (!current) return statuses[0];
  const index = statuses.indexOf(current.toLowerCase());
  if (index === -1) return statuses[0];
  if (index === statuses.length - 1) return null;
  return statuses[index + 1];
};

const isPastOrCurrent = (current, status) => {
  if (!current || !status) return false;
  const currentIndex = statuses.indexOf(current.toLowerCase());
  const statusIndex = statuses.indexOf(status.toLowerCase());
  return statusIndex !== -1 && currentIndex !== -1 && statusIndex <= currentIndex;
};

const updateStatus = async (order) => {
  const next = getNextStatus(order.status);
  if (!next) return;

  updating.value = order.id;
  try {
    await client.put(`/admin/orders/${order.id}`, {
      status: next
    });
    await fetchOrders();
  } catch (err) {
    console.error('Update status failed', err);
  } finally {
    updating.value = null;
  }
};

const viewDetails = (order) => {
  selectedOrder.value = order;
  showDetailModal.value = true;
};

onMounted(fetchOrders);
</script>
