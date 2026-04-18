<template>
  <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ t.products }}</h2>
        <p class="text-sm text-slate-500 font-medium">{{ t.products_sub_title }}</p>
      </div>
      <Button @click="openCreateModal">
        <template #icon-left><Plus class="w-4 h-4" /></template>
        {{ t.add_product }}
      </Button>
    </div>

    <!-- Filters and Search -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div class="md:col-span-2">
        <Input 
          v-model="search"
          :placeholder="t.search_product"
          class-name="shadow-sm"
        >
          <template #icon><Search class="w-5 h-5 text-slate-400" /></template>
        </Input>
      </div>
      <div>
        <select 
          v-model="filterCategory"
          class="w-full h-[42px] px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm font-medium"
        >
          <option value="">{{ t.all_categories }}</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>
      <div>
        <select 
          v-model="filterAvailability"
          class="w-full h-[42px] px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-sm font-medium"
        >
          <option value="">{{ t.any_status }}</option>
          <option value="1">{{ t.available }}</option>
          <option value="0">{{ t.out_of_stock }}</option>
        </select>
      </div>
    </div>

    <!-- Products Table -->
    <Card no-padding class="overflow-hidden">
      <div v-if="loading" class="p-12 flex flex-col items-center justify-center gap-4 text-slate-400">
        <Loader2 class="w-10 h-10 animate-spin text-primary" />
        <span class="font-medium">{{ t.loading }}</span>
      </div>

      <div v-else-if="filteredProducts.length === 0" class="p-20 text-center space-y-4">
        <div class="inline-flex p-4 rounded-full bg-slate-50 text-slate-300">
          <ShoppingBag class="w-12 h-12" />
        </div>
        <p class="text-lg font-bold text-slate-400">{{ t.no_products }}</p>
        <Button variant="secondary" @click="openCreateModal">{{ t.add_new_item }}</Button>
      </div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-left">
          <thead>
            <tr class="bg-slate-50/50 border-y border-slate-100">
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">{{ t.product }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">{{ t.categories }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">{{ t.price }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">{{ t.status }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">{{ t.actions }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="product in filteredProducts" :key="product.id" class="group hover:bg-slate-50/80 transition-colors">
              <td class="px-6 py-4">
                <div class="flex items-center gap-4">
                  <div class="h-12 w-12 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0 group-hover:scale-105 transition-transform">
                    <img 
                      v-if="product.image_url" 
                      :src="product.image_url" 
                      class="h-full w-full object-cover" 
                      @error="handleImageError"
                    />
                    <div v-else class="h-full w-full flex items-center justify-center text-slate-300">
                      <Image class="w-6 h-6" />
                    </div>
                  </div>
                  <div class="flex flex-col">
                    <span class="text-sm font-extrabold text-slate-900">{{ product.name }}</span>
                    <span class="text-xs text-slate-400 line-clamp-1 max-w-[200px]">{{ product.description }}</span>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <span class="px-2 py-1 bg-slate-50 text-slate-600 rounded-lg text-xs font-extrabold ring-1 ring-slate-100 uppercase tracking-wider">
                  {{ product.category?.name || 'Non catégorisé' }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm font-extrabold text-slate-900">{{ parseFloat(product.price).toFixed(2) }} {{ t.currency }}</td>
              <td class="px-6 py-4">
                <button 
                  @click="toggleAvailability(product)"
                  :class="[
                    'px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest ring-1 transition-all',
                    product.is_available 
                      ? 'bg-emerald-50 text-emerald-600 ring-emerald-100 hover:bg-emerald-100' 
                      : 'bg-red-50 text-red-600 ring-red-100 hover:bg-red-100'
                  ]"
                >
                  {{ product.is_available ? t.in_stock : t.sold_out }}
                </button>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button @click="openEditModal(product)" class="p-2 rounded-lg text-slate-400 hover:bg-sky-50 hover:text-sky-600 transition-all shadow-xs">
                    <Edit3 class="w-4 h-4" />
                  </button>
                  <button @click="confirmDelete(product)" class="p-2 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all shadow-xs">
                    <Trash2 class="w-4 h-4" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </Card>

    <!-- Create/Edit Modal -->
    <Modal 
      :show="showModal" 
      :title="isEditing ? t.edit_product : t.add_new_product" 
      size="lg"
      @close="showModal = false"
    >
      <form @submit.prevent="saveProduct" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
          <Input 
            :label="t.product_name"
            v-model="form.name"
            :placeholder="t.product_placeholder"
            required
            :error="errors.name"
          />
          
          <div class="space-y-1.5">
            <label class="block text-sm font-medium text-slate-700">{{ t.categories }}</label>
            <select 
              v-model="form.category_id"
              class="w-full h-[42px] px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-xs font-semibold"
              required
            >
              <option value="" disabled>{{ t.select_category }}</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
          </div>

          <Input 
            :label="t.price + ' (' + t.currency + ')'"
            type="number"
            step="0.01"
            v-model="form.price"
            placeholder="9.99"
            required
            :error="errors.price"
          />

          <div class="col-span-full">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ t.description }}</label>
            <textarea 
              v-model="form.description"
              rows="3"
              class="w-full px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-xs font-medium"
              :placeholder="t.description_placeholder"
            ></textarea>
          </div>
        </div>

        <div class="space-y-4">
          <label class="block text-sm font-medium text-slate-700">{{ t.product_image }}</label>
          <div 
            class="h-48 w-full border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center bg-slate-50/50 hover:bg-slate-50 hover:border-primary/30 transition-all cursor-pointer relative overflow-hidden group"
            @click="$refs.fileInput.click()"
          >
            <img v-if="previewImage" :src="previewImage" class="h-full w-full object-cover" />
            <div v-else class="flex flex-col items-center text-slate-400 group-hover:text-primary transition-colors">
              <UploadCloud class="w-10 h-10 mb-2" />
              <p class="text-xs font-bold uppercase tracking-widest">{{ t.click_upload }}</p>
              <p class="text-[10px] mt-1">{{ t.upload_hint }}</p>
            </div>
            
            <input 
              type="file" 
              ref="fileInput" 
              class="hidden" 
              accept="image/*" 
              @change="handleFileUpload"
            />
          </div>

          <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl ring-1 ring-slate-100">
            <div class="flex-1">
              <p class="text-sm font-bold text-slate-800">{{ t.immediately_available }}</p>
              <p class="text-[10px] text-slate-500 font-medium">{{ t.available_hint }}</p>
            </div>
            <button 
              type="button"
              @click="form.is_available = !form.is_available"
              class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
              :class="form.is_available ? 'bg-primary' : 'bg-slate-300'"
            >
              <span 
                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                :class="form.is_available ? 'translate-x-5' : 'translate-x-0'"
              ></span>
            </button>
          </div>
        </div>
      </form>
      <template #footer>
        <Button variant="secondary" @click="showModal = false">{{ t.cancel }}</Button>
        <Button @click="saveProduct" :loading="saving">
          {{ isEditing ? t.update_changes : t.add_product }}
        </Button>
      </template>
    </Modal>

    <!-- Delete Confirmation -->
    <Modal 
      :show="showDeleteModal" 
      :title="t.delete_product_title" 
      size="sm"
      @close="showDeleteModal = false"
    >
      <p class="text-sm text-slate-600 leading-relaxed font-medium">
        {{ t.delete_product_confirm.replace('{name}', selectedProduct?.name || '') }}
      </p>
      <template #footer>
        <Button variant="secondary" @click="showDeleteModal = false">{{ t.keep_it }}</Button>
        <Button variant="danger" @click="handleDelete" :loading="saving">
          {{ t.yes_delete }}
        </Button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { 
  Plus, Search, Edit3, Trash2, 
  ShoppingBag, Image, UploadCloud, 
  Loader2 
} from 'lucide-vue-next';
import client from '../api/client';
import Button from '../components/Button.vue';
import Input from '../components/Input.vue';
import Card from '../components/Card.vue';
import Modal from '../components/Modal.vue';
import t from '../utils/lang';

const products = ref([]);
const categories = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const showDeleteModal = ref(false);
const isEditing = ref(false);
const selectedProduct = ref(null);

const search = ref('');
const filterCategory = ref('');
const filterAvailability = ref('');
const previewImage = ref(null);
const fileData = ref(null);

const form = reactive({
  name: '',
  category_id: '',
  price: '',
  description: '',
  is_available: true,
});

const errors = reactive({
  name: '',
  price: '',
});

const filteredProducts = computed(() => {
  return products.value.filter(p => {
    const productName = p?.name || '';
    const matchesSearch = productName.toLowerCase().includes(search.value.toLowerCase());
    const matchesCategory = !filterCategory.value || p?.category_id == filterCategory.value;
    const matchesAvailability = !filterAvailability.value || (p?.is_available ? '1' : '0') === filterAvailability.value;
    return matchesSearch && matchesCategory && matchesAvailability;
  });
});

const fetchData = async () => {
  loading.value = true;
  try {
    const [prodRes, catRes] = await Promise.all([
      client.get('/admin/products'),
      client.get('/admin/categories')
    ]);
    products.value = prodRes.data.data || prodRes.data;
    categories.value = catRes.data;
  } catch (err) {
    console.error('Fetch failed', err);
  } finally {
    loading.value = false;
  }
};

const openCreateModal = () => {
  isEditing.value = false;
  selectedProduct.value = null;
  Object.assign(form, {
    name: '',
    category_id: '',
    price: '',
    description: '',
    is_available: true,
  });
  previewImage.value = null;
  fileData.value = null;
  errors.name = '';
  errors.price = '';
  showModal.value = true;
};

const openEditModal = (product) => {
  isEditing.value = true;
  selectedProduct.value = product;
  Object.assign(form, {
    name: product.name,
    category_id: product.category_id,
    price: product.price,
    description: product.description || '',
    is_available: Boolean(product.is_available),
  });
  previewImage.value = product.image_url;
  fileData.value = null;
  errors.name = '';
  errors.price = '';
  showModal.value = true;
};

const confirmDelete = (product) => {
  selectedProduct.value = product;
  showDeleteModal.value = true;
};

const handleFileUpload = (e) => {
  const file = e.target.files[0];
  if (!file) return;
  
  fileData.value = file;
  previewImage.value = URL.createObjectURL(file);
};

const toggleAvailability = async (product) => {
  try {
    await client.put(`/admin/products/${product.id}`, {
      ...product,
      is_available: !product.is_available
    });
    fetchData();
  } catch (err) {
    console.error('Toggle failed', err);
  }
};

const saveProduct = async () => {
  saving.value = true;
  
  // Use FormData for image upload
  const formData = new FormData();
  for (const key in form) {
    formData.append(key, form[key] === true ? 1 : form[key] === false ? 0 : form[key]);
  }
  if (fileData.value) {
    formData.append('image', fileData.value);
  }

  // Handle PUT method simulation for multipart/form-data
  if (isEditing.value) {
    formData.append('_method', 'PUT');
  }

  try {
    const url = isEditing.value 
      ? `/admin/products/${selectedProduct.value.id}` 
      : '/admin/products';
    
    await client.post(url, formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    
    await fetchData();
    showModal.value = false;
  } catch (err) {
    if (err.response?.data?.errors) {
      Object.assign(errors, {
        name: err.response.data.errors.name?.[0] || '',
        price: err.response.data.errors.price?.[0] || '',
      });
    }
  } finally {
    saving.value = false;
  }
};

const handleDelete = async () => {
  saving.value = true;
  try {
    await client.delete(`/admin/products/${selectedProduct.value.id}`);
    await fetchData();
    showDeleteModal.value = false;
  } catch (err) {
    console.error('Delete failed', err);
  } finally {
    saving.value = false;
  }
};

const handleImageError = (e) => {
  e.target.src = ''; // Clear source to show fallback
};

onMounted(fetchData);
</script>
