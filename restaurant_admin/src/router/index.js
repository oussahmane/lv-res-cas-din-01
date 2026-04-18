import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('../pages/Login.vue'),
    meta: { guest: true, layout: 'auth' },
  },
  {
    path: '/',
    component: () => import('../layouts/AdminLayout.vue'),
    meta: { auth: true },
    children: [
      {
        path: '',
        name: 'dashboard',
        component: () => import('../pages/Dashboard.vue'),
      },
      {
        path: 'categories',
        name: 'categories',
        component: () => import('../pages/Categories.vue'),
      },
      {
        path: 'products',
        name: 'products',
        component: () => import('../pages/Products.vue'),
      },
      {
        path: 'orders',
        name: 'orders',
        component: () => import('../pages/Orders.vue'),
      },
      {
        path: 'settings',
        name: 'settings',
        component: () => import('../pages/Settings.vue'),
      },
    ],
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach(async (to) => {
  const authStore = useAuthStore();

  if (to.meta.auth && !authStore.isAuthenticated) {
    return { name: 'login' };
  } else if (to.meta.guest && authStore.isAuthenticated) {
    return { name: 'dashboard' };
  }
});

export default router;
