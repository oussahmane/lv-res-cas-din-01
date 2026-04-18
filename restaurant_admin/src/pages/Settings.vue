<template>
  <div class="max-w-4xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="flex items-center gap-4">
      <div class="p-3 bg-primary/10 text-primary rounded-2xl">
        <Settings class="w-8 h-8" />
      </div>
      <div>
        <h2 class="text-2xl font-black text-slate-900 tracking-tight">{{ t.account_settings }}</h2>
        <p class="text-sm text-slate-500 font-medium italic">{{ t.profile_sub }}</p>
      </div>
    </div>

    <!-- Profile Section -->
    <Card :title="t.public_profile" :subtitle="t.profile_sub_info">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <Input 
          :label="t.full_name"
          v-model="profile.name"
          :placeholder="t.full_name"
        />
        <Input 
          :label="t.email_address"
          v-model="profile.email"
          type="email"
          disabled
          class-name="opacity-60 bg-slate-50"
        />
        <div class="col-span-full">
          <Input 
            :label="t.phone_number"
            v-model="profile.phone"
            placeholder="+213 000 000 000"
          />
        </div>
      </div>
      <template #footer>
        <Button @click="updateProfile" :loading="updating">{{ t.save_profile }}</Button>
      </template>
    </Card>

    <!-- Password Section -->
    <Card :title="t.change_password" :subtitle="t.password_sub">
      <div class="space-y-4 max-w-md">
        <Input 
          :label="t.current_password"
          type="password"
          v-model="password.current"
          placeholder="••••••••"
        />
        <Input 
          :label="t.new_password"
          type="password"
          v-model="password.new"
          placeholder="••••••••"
        />
        <Input 
          :label="t.confirm_password"
          type="password"
          v-model="password.confirm"
          placeholder="••••••••"
        />
      </div>
      <template #footer>
        <Button @click="changePassword" :loading="changing">{{ t.update_password }}</Button>
      </template>
    </Card>

    <!-- Danger Zone -->
    <div class="p-6 bg-red-50 border border-red-200 rounded-2xl flex items-center justify-between group overflow-hidden relative">
      <div class="absolute -right-4 -bottom-4 text-red-500/5 group-hover:scale-110 transition-transform duration-700">
        <Trash2 class="w-24 h-24" />
      </div>
      <div class="relative z-10">
        <h4 class="text-lg font-extrabold text-red-900">{{ t.danger_zone }}</h4>
        <p class="text-sm text-red-700 font-medium mt-1">{{ t.delete_account_sub }}</p>
      </div>
      <Button variant="danger" class-name="relative z-10 shadow-lg shadow-red-200 hover:shadow-red-300">
        {{ t.delete_account }}
      </Button>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { Settings, Trash2 } from 'lucide-vue-next';
import Card from '../components/Card.vue';
import Input from '../components/Input.vue';
import Button from '../components/Button.vue';
import { useAuthStore } from '../stores/auth';
import t from '../utils/lang';

const authStore = useAuthStore();
const updating = ref(false);
const changing = ref(false);

const profile = reactive({
  name: authStore.user?.name || 'Administrator',
  email: authStore.user?.email || 'admin@example.com',
  phone: '',
});

const password = reactive({
  current: '',
  new: '',
  confirm: '',
});

const updateProfile = async () => {
  updating.value = true;
  // Delay to simulate API call
  await new Promise(r => setTimeout(r, 1000));
  updating.value = false;
  alert('Profile updated (simulation)');
};

const changePassword = async () => {
  changing.value = true;
  await new Promise(r => setTimeout(r, 1000));
  changing.value = false;
  alert('Password changed (simulation)');
};
</script>
