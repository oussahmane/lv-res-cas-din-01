import { defineStore } from 'pinia';
import client from '../api/client';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    loading: false,
    error: null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
  },

  actions: {
    async login(credentials) {
      this.loading = true;
      this.error = null;
      try {
        const response = await client.post('/admin/login', {
          ...credentials,
          device_name: 'admin_dashboard'
        });
        this.token = response.data.token;
        this.user = response.data.user;
        
        localStorage.setItem('token', this.token);
        return true;
      } catch (err) {
        console.error('Login error detail:', err.response?.data || err);
        this.error = err.response?.data?.message || 'Login failed';
        return false;
      } finally {
        this.loading = false;
      }
    },

    async logout() {
      try {
        await client.post('/admin/logout');
      } catch (err) {
        console.error('Logout failed', err);
      } finally {
        this.user = null;
        this.token = null;
        localStorage.removeItem('token');
      }
    },

    async fetchUser() {
      if (!this.token) return;
      
      try {
        const response = await client.get('/admin/user');
        this.user = response.data;
      } catch (err) {
        this.logout();
      }
    }
  }
});
