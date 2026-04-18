<template>
  <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ t.categories }}</h2>
        <p class="text-sm text-slate-500 font-medium">{{ t.categories_sub_title }}</p>
      </div>
      <Button @click="openCreateModal">
        <template #icon-left><Plus class="w-4 h-4" /></template>
        {{ t.add_category }}
      </Button>
    </div>

    <!-- Categories List -->
    <Card no-padding class="overflow-hidden">
      <div v-if="loading" class="p-12 flex flex-col items-center justify-center gap-4 text-slate-400">
        <Loader2 class="w-10 h-10 animate-spin text-primary" />
        <span class="font-medium">{{ t.loading }}</span>
      </div>

      <div v-else-if="categories.length === 0" class="p-20 text-center space-y-4">
        <div class="inline-flex p-4 rounded-full bg-slate-50 text-slate-300">
          <Layers class="w-12 h-12" />
        </div>
        <p class="text-lg font-bold text-slate-400">{{ t.no_categories }}</p>
        <Button variant="secondary" @click="openCreateModal">{{ t.first_category }}</Button>
      </div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-left">
          <thead>
            <tr class="bg-slate-50/50 border-y border-slate-100">
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">ID</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">{{ t.name }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">{{ t.created_at }}</th>
              <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">{{ t.actions }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="category in categories" :key="category.id" class="group hover:bg-slate-50/80 transition-colors">
              <td class="px-6 py-4 text-sm font-bold text-slate-400 group-hover:text-slate-900">#{{ category.id }}</td>
              <td class="px-6 py-4 text-sm font-extrabold text-slate-900 capitalize">{{ category.name }}</td>
              <td class="px-6 py-4 text-sm text-slate-500 font-medium">{{ formatDate(category.created_at) }}</td>
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button @click="openEditModal(category)" class="p-2 rounded-lg text-slate-400 hover:bg-sky-50 hover:text-sky-600 transition-all">
                    <Edit3 class="w-4 h-4" />
                  </button>
                  <button @click="confirmDelete(category)" class="p-2 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all">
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
      :title="isEditing ? t.edit_category : t.create_category" 
      @close="showModal = false"
    >
      <form @submit.prevent="saveCategory" class="space-y-4">
        <Input 
          :label="t.category_name"
          v-model="form.name"
          :placeholder="t.category_placeholder"
          required
          :error="errors.name"
        />
      </form>
      <template #footer>
        <Button variant="secondary" @click="showModal = false">{{ t.cancel }}</Button>
        <Button @click="saveCategory" :loading="saving">
          {{ isEditing ? t.update_changes : t.create_category }}
        </Button>
      </template>
    </Modal>

    <!-- Delete Confirmation Modal -->
    <Modal 
      :show="showDeleteModal" 
      :title="t.delete_category_title" 
      size="sm"
      @close="showDeleteModal = false"
    >
      <p class="text-sm text-slate-600 leading-relaxed">
        {{ t.delete_category_confirm.replace('{name}', selectedCategory?.name || '') }}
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
import { ref, reactive, onMounted } from 'vue';
import { Plus, Edit3, Trash2, Layers, Loader2 } from 'lucide-vue-next';
import client from '../api/client';
import Button from '../components/Button.vue';
import Input from '../components/Input.vue';
import Card from '../components/Card.vue';
import Modal from '../components/Modal.vue';
import t from '../utils/lang';

const categories = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const showDeleteModal = ref(false);
const isEditing = ref(false);
const selectedCategory = ref(null);

const form = reactive({
  name: '',
});

const errors = reactive({
  name: '',
});

const fetchCategories = async () => {
  loading.value = true;
  try {
    const res = await client.get('/admin/categories');
    categories.value = res.data.data || res.data;
  } catch (err) {
    console.error('Fetch categories failed', err);
  } finally {
    loading.value = false;
  }
};

const openCreateModal = () => {
  isEditing.value = false;
  selectedCategory.value = null;
  form.name = '';
  errors.name = '';
  showModal.value = true;
};

const openEditModal = (category) => {
  isEditing.value = true;
  selectedCategory.value = category;
  form.name = category.name;
  errors.name = '';
  showModal.value = true;
};

const confirmDelete = (category) => {
  selectedCategory.value = category;
  showDeleteModal.value = true;
};

const saveCategory = async () => {
  if (!form.name) {
    errors.name = t.category_name + ' est requis';
    return;
  }

  saving.value = true;
  try {
    if (isEditing.value) {
      await client.put(`/admin/categories/${selectedCategory.value.id}`, form);
    } else {
      await client.post('/admin/categories', form);
    }
    await fetchCategories();
    showModal.value = false;
  } catch (err) {
    if (err.response?.data?.errors) {
      errors.name = err.response.data.errors.name?.[0] || '';
    } else {
      console.error('Save category failed', err);
    }
  } finally {
    saving.value = false;
  }
};

const handleDelete = async () => {
  saving.value = true;
  try {
    await client.delete(`/admin/categories/${selectedCategory.value.id}`);
    await fetchCategories();
    showDeleteModal.value = false;
  } catch (err) {
    console.error('Delete category failed', err);
  } finally {
    saving.value = false;
  }
};

const formatDate = (dateString) => {
  if (!dateString) return '-';
  const date = new Date(dateString);
  return new Intl.DateTimeFormat('fr-FR', { dateStyle: 'medium' }).format(date);
};

onMounted(fetchCategories);
</script>
