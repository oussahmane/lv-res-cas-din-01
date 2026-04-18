<template>
  <div class="min-h-screen flex items-center justify-center bg-slate-50 p-6">
    <div class="w-full max-w-md space-y-8 animate-in fade-in zoom-in duration-500">
      <!-- Logo / Header -->
      <div class="text-center">
        <div class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-primary/10 text-primary mb-4 transform hover:rotate-6 transition-transform">
          <Utensils class="w-8 h-8" />
        </div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">RestoAdmin</h2>
        <p class="mt-2 text-sm text-slate-500 font-medium">{{ t.login_sub }}</p>
      </div>

      <!-- Login Form Card -->
      <Card no-padding class="shadow-xl ring-1 ring-slate-200">
        <form @submit.prevent="handleLogin" class="p-8 space-y-6">
          <div v-if="authStore.error" class="p-3 bg-red-50 border border-red-100 rounded-lg text-sm text-red-600 font-medium flex items-center gap-2">
            <AlertCircle class="w-4 h-4" />
            {{ authStore.error }}
          </div>

          <Input
            :label="t.email_address"
            type="email"
            v-model="form.email"
            placeholder="admin@resto.com"
            required
            :error="vErrors.email"
          >
            <template #icon><Mail class="w-5 h-5" /></template>
          </Input>

          <Input
            :label="t.password"
            type="password"
            v-model="form.password"
            placeholder="••••••••"
            required
            :error="vErrors.password"
          >
            <template #icon><Lock class="w-5 h-5" /></template>
          </Input>

          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-sm">
              <input type="checkbox" id="remember" class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary/50 transition-all cursor-pointer" />
              <label for="remember" class="text-slate-600 select-none cursor-pointer">{{ t.remember_me }}</label>
            </div>
            <a href="#" class="text-sm font-semibold text-primary hover:text-orange-600 transition-colors">{{ t.forgot_password }}</a>
          </div>

          <Button
            type="submit"
            block
            :loading="authStore.loading"
          >
            {{ t.sign_in }}
          </Button>
        </form>
      </Card>

      <!-- Footer Info -->
      <p class="text-center text-xs text-slate-400 font-medium">
        &copy; {{ new Date().getFullYear() }} Antigravity Restaurant Management. <br/> {{ t.rights_reserved }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import { Mail, Lock, Utensils, AlertCircle } from 'lucide-vue-next';
import { useAuthStore } from '../stores/auth';
import Button from '../components/Button.vue';
import Input from '../components/Input.vue';
import Card from '../components/Card.vue';
import t from '../utils/lang';

const router = useRouter();
const authStore = useAuthStore();

const form = reactive({
  email: '',
  password: '',
});

const vErrors = reactive({
  email: '',
  password: '',
});

const handleLogin = async () => {
  // Simple validation
  vErrors.email = !form.email ? t.email_required : '';
  vErrors.password = !form.password ? t.password_required : '';
  
  if (vErrors.email || vErrors.password) return;

  const success = await authStore.login(form);
  if (success) {
    router.push({ name: 'dashboard' });
  }
};
</script>
