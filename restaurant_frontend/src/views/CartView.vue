<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { useCartStore } from '../stores/cart'
import { ShoppingCart, Trash2, Plus, Minus, ArrowRight, ArrowLeft } from 'lucide-vue-next'

const cartStore = useCartStore()

const items = computed(() => cartStore.items)
const totalPrice = computed(() => cartStore.totalPrice)
const totalItems = computed(() => cartStore.totalItems)

const updateQuantity = (productId, quantity) => {
  cartStore.updateQuantity(productId, quantity)
}

const removeItem = (productId) => {
  cartStore.removeFromCart(productId)
}
</script>

<template>
  <div class="max-w-4xl mx-auto space-y-10 animate-in fade-in duration-500">
    <header class="text-center space-y-4">
      <h1 class="text-4xl font-extrabold tracking-tight">Votre Panier</h1>
      <p class="text-gray-500 dark:text-gray-400">Consultez votre délicieuse sélection avant de passer à la caisse.</p>
    </header>

    <div v-if="items.length > 0" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
      <!-- Cart Items -->
      <div class="lg:col-span-2 space-y-6">
        <div 
          v-for="item in items" 
          :key="item.id" 
          class="flex items-center gap-6 p-6 bg-white dark:bg-gray-900 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-sm transition-all hover:shadow-md group"
        >
          <img 
            :src="item.image || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80'" 
            :alt="item.name"
            class="w-24 h-24 object-cover rounded-2xl flex-shrink-0"
          >
          
          <div class="flex-grow space-y-2">
            <h3 class="font-bold text-lg text-gray-900 dark:text-white leading-tight">{{ item.name }}</h3>
            <p class="text-primary-600 font-extrabold text-lg font-mono">{{ item.price.toLocaleString() }} DA</p>
            
            <div class="flex items-center justify-between">
              <!-- Quantity Controls -->
              <div class="flex items-center bg-gray-50 dark:bg-gray-800 rounded-xl p-1 border border-gray-100 dark:border-gray-700">
                <button @click="updateQuantity(item.id, item.quantity - 1)" class="p-1 hover:text-primary-600 transition-colors"><Minus class="w-4 h-4" /></button>
                <span class="w-8 text-center text-sm font-bold">{{ item.quantity }}</span>
                <button @click="updateQuantity(item.id, item.quantity + 1)" class="p-1 hover:text-primary-600 transition-colors"><Plus class="w-4 h-4" /></button>
              </div>

              <!-- Delete Button -->
              <button 
                @click="removeItem(item.id)" 
                class="text-gray-400 hover:text-red-500 transition-colors p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-950/20"
              >
                <Trash2 class="w-5 h-5" />
              </button>
            </div>
          </div>
        </div>

        <router-link to="/" class="inline-flex items-center gap-2 text-primary-600 font-bold hover:underline py-4">
          <ArrowLeft class="w-5 h-5" />
          Ajouter d'autres articles
        </router-link>
      </div>

      <!-- Order Summary -->
      <div class="lg:col-span-1">
        <div class="bg-gray-900 dark:bg-black text-white p-8 rounded-3xl space-y-8 sticky top-24 shadow-2xl">
          <div class="space-y-4">
            <h4 class="text-xl font-bold border-b border-gray-800 pb-4">Résumé de la Commande</h4>
            <div class="space-y-3 opacity-80 text-sm">
              <div class="flex justify-between">
                <span>Sous-total articles</span>
                <span>{{ totalPrice.toLocaleString() }} DA</span>
              </div>
              <div class="flex justify-between">
                <span>Frais de livraison</span>
                <span class="text-primary-400 font-bold uppercase tracking-widest text-[10px] mt-1 pr-1 pl-1 bg-primary-400/10 rounded-md">Gratuit</span>
              </div>
            </div>
          </div>

          <div class="pt-6 border-t border-gray-800 space-y-6">
            <div class="flex justify-between items-end">
              <span class="font-bold text-lg">Montant Total</span>
              <span class="text-3xl font-extrabold text-primary-500 font-mono tracking-tight">{{ totalPrice.toLocaleString() }} DA</span>
            </div>
            
            <p class="text-[10px] text-gray-500 text-center uppercase tracking-[0.2em] font-medium leading-relaxed">
              Taxes et frais de préparation inclus.
            </p>

            <router-link 
              to="/checkout" 
              class="w-full flex items-center justify-center gap-3 py-4 bg-primary-600 hover:bg-primary-700 text-white rounded-2xl font-bold text-lg transition-all shadow-xl shadow-primary-600/20 active:scale-95 group"
            >
              Passer à la Caisse
              <ArrowRight class="w-5 h-5 transition-transform group-hover:translate-x-1" />
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty Cart State -->
    <div v-else class="text-center py-24 space-y-8 bg-white dark:bg-gray-900 rounded-[3rem] border border-gray-100 dark:border-gray-800 shadow-sm animate-in fade-in slide-in-from-bottom-5 duration-700">
      <div class="w-32 h-32 mx-auto bg-gray-50 dark:bg-gray-800 rounded-full flex items-center justify-center">
        <ShoppingCart class="w-16 h-16 text-gray-300" />
      </div>
      <div class="space-y-2">
        <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Votre panier se sent seul.</h2>
        <p class="text-gray-500 dark:text-gray-400 max-w-sm mx-auto leading-relaxed">Remplissez-le de délicieux articles de notre cuisine gourmet et rendez votre journée savoureuse.</p>
      </div>
      <router-link to="/" class="btn-primary inline-flex items-center gap-2 px-10 py-4 rounded-2xl shadow-xl shadow-primary-600/20">
        Commencer à Parcourir le Menu
        <ArrowRight class="w-5 h-5" />
      </router-link>
    </div>
  </div>
</template>
