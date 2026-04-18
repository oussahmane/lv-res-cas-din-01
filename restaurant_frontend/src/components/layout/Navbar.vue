<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { ShoppingCart, Utensils, Menu, X } from 'lucide-vue-next'
import { useCartStore } from '../../stores/cart'
import { ref } from 'vue'

const cartStore = useCartStore()
const isMenuOpen = ref(false)

const cartItemCount = computed(() => cartStore.totalItems)

const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value
}
</script>

<template>
  <nav class="sticky top-0 z-50 bg-white/80 dark:bg-gray-950/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800">
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-between h-16">
        <!-- Logo -->
        <router-link to="/" class="flex items-center gap-2 text-primary-600 font-bold text-xl">
          <Utensils class="w-6 h-6" />
          <span>PexilioRestaurant</span>
        </router-link>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center gap-8">
          <router-link to="/" class="text-gray-600 hover:text-primary-600 dark:text-gray-300 transition-colors">Accueil</router-link>
          <router-link to="/cart" class="relative group">
            <ShoppingCart class="w-6 h-6 text-gray-600 group-hover:text-primary-600 dark:text-gray-300 transition-colors" />
            <span 
              v-if="cartItemCount > 0" 
              class="absolute -top-2 -right-2 bg-primary-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full min-w-[20px] flex items-center justify-center border-2 border-white dark:border-gray-950"
            >
              {{ cartItemCount }}
            </span>
          </router-link>
        </div>

        <!-- Mobile Menu Button -->
        <div class="flex md:hidden items-center gap-4">
          <router-link to="/cart" class="relative group">
            <ShoppingCart class="w-6 h-6 text-gray-600 group-hover:text-primary-600 dark:text-gray-300 transition-colors" />
            <span 
              v-if="cartItemCount > 0" 
              class="absolute -top-2 -right-2 bg-primary-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full min-w-[20px] flex items-center justify-center border-2 border-white dark:border-gray-950"
            >
              {{ cartItemCount }}
            </span>
          </router-link>
          <button @click="toggleMenu" class="text-gray-600 dark:text-gray-300 p-1">
            <Menu v-if="!isMenuOpen" class="w-6 h-6" />
            <X v-else class="w-6 h-6" />
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Navigation Overlay -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="translate-y-[-10px] opacity-0"
      enter-to-class="translate-y-0 opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="translate-y-0 opacity-100"
      leave-to-class="translate-y-[-10px] opacity-0"
    >
      <div v-if="isMenuOpen" class="md:hidden bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 py-4 px-4 space-y-4 shadow-lg">
        <router-link to="/" class="block text-gray-600 dark:text-gray-300 hover:text-primary-600 py-2 font-medium" @click="isMenuOpen = false">Accueil</router-link>
        <router-link to="/cart" class="block text-gray-600 dark:text-gray-300 hover:text-primary-600 py-2 font-medium" @click="isMenuOpen = false">Mon Panier ({{ cartItemCount }})</router-link>
      </div>
    </transition>
  </nav>
</template>
