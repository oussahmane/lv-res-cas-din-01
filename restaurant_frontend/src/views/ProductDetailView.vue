<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getProduct } from '../api'
import { useCartStore } from '../stores/cart'
import Toast from '../components/ui/Toast.vue'
import { ChevronLeft, ShoppingCart, Plus, Minus, Info, AlertCircle } from 'lucide-vue-next'

const route = useRoute()
const router = useRouter()
const cartStore = useCartStore()
const product = ref(null)
const isLoading = ref(true)
const quantity = ref(1)
const showToast = ref(false)
const error = ref(null)

onMounted(async () => {
  try {
    const res = await getProduct(route.params.id)
    product.value = res.data.data
  } catch (err) {
    console.error('Error fetching product:', err)
    error.value = 'Product not found. It might have been removed or the link is broken.'
  } finally {
    isLoading.value = false
  }
})

const addToCart = () => {
  if (!product.value) return
  cartStore.addToCart(product.value, quantity.value)
  showToast.value = true
}

const increment = () => quantity.value++
const decrement = () => {
  if (quantity.value > 1) quantity.value--
}
</script>

<template>
  <div class="space-y-8 animate-in fade-in duration-500">
    <router-link to="/" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-primary-600 transition-colors">
      <ChevronLeft class="w-4 h-4" />
      Retour au Menu
    </router-link>

    <div v-if="isLoading" class="grid grid-cols-1 md:grid-cols-2 gap-12 animate-pulse">
      <div class="aspect-square bg-gray-100 dark:bg-gray-800 rounded-3xl"></div>
      <div class="space-y-6">
        <div class="h-10 bg-gray-100 dark:bg-gray-800 rounded-xl w-3/4"></div>
        <div class="h-20 bg-gray-100 dark:bg-gray-800 rounded-xl w-full"></div>
        <div class="h-12 bg-gray-100 dark:bg-gray-800 rounded-xl w-1/2"></div>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="text-center py-24 px-6 bg-red-50/10 dark:bg-red-900/10 border-2 border-dashed border-red-200 dark:border-red-900/20 rounded-[3rem] space-y-6 max-w-2xl mx-auto">
      <div class="w-20 h-20 mx-auto bg-red-100 dark:bg-red-900/30 text-red-600 rounded-full flex items-center justify-center shadow-lg shadow-red-500/10">
        <AlertCircle class="w-10 h-10" />
      </div>
      <div class="space-y-2">
        <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Oups ! Plat non trouvé</h2>
        <p class="text-gray-500 dark:text-gray-400 font-medium max-w-md mx-auto">{{ error }}</p>
      </div>
      <router-link to="/" class="btn-primary inline-flex items-center gap-2 px-8 py-3 rounded-2xl font-bold">
        Découvrir d'autres Plats
      </router-link>
    </div>

    <div v-if="product" class="grid grid-cols-1 md:grid-cols-2 gap-12">
      <!-- Product Image -->
      <div class="relative group aspect-square rounded-3xl overflow-hidden shadow-2xl shadow-primary-600/5">
        <img 
          :src="product.image || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'" 
          :alt="product.name"
          class="w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-110"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
        <div v-if="product.is_featured" class="absolute top-6 left-6 px-4 py-1.5 bg-yellow-500 text-white text-xs font-black uppercase tracking-tighter rounded-full shadow-lg">Plat Vedette</div>
      </div>

      <!-- Product Content -->
      <div class="flex flex-col justify-center space-y-8">
        <div class="space-y-4">
          <div v-if="product.category" class="inline-block px-3 py-1 rounded-full bg-primary-50 dark:bg-primary-950/30 text-primary-600 text-xs font-bold uppercase tracking-widest border border-primary-600/20">
            {{ product.category.name }}
          </div>
          <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white leading-tight">
            {{ product.name }}
          </h1>
          <p class="text-3xl font-extrabold text-primary-600">
            {{ product.price.toLocaleString() }} <span class="text-sm uppercase tracking-widest ml-1 font-semibold opacity-60 text-gray-500">DA</span>
          </p>
        </div>

        <div class="space-y-6">
          <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed antialiased">
            {{ product.description || 'Découvrez un chef-d\'œuvre culinaire préparé avec les meilleurs ingrédients et un équilibre parfait des saveurs. Chaque bouchée est une invitation à l\'excellence gourmet.' }}
          </p>

          <div class="flex items-center gap-4 py-4 px-6 bg-blue-50/50 dark:bg-blue-900/10 border border-blue-100 dark:border-blue-900/20 rounded-2xl">
            <Info class="w-6 h-6 text-blue-600 shrink-0" />
            <p class="text-sm text-blue-700 dark:text-blue-300 font-medium">Tous nos plats sont préparés frais à la commande pour garantir un maximum de saveur et de qualité.</p>
          </div>
        </div>

        <!-- Add to Cart Controls -->
        <div class="flex flex-col sm:flex-row items-center gap-6 pt-4">
          <div class="flex items-center bg-gray-100 dark:bg-gray-800 rounded-2xl p-1.5 border border-gray-200 dark:border-gray-700 w-full sm:w-auto">
            <button @click="decrement" class="w-12 h-12 flex items-center justify-center rounded-xl hover:bg-white dark:hover:bg-gray-700 hover:shadow-sm transition-all duration-200 active:scale-90"><Minus class="w-5 h-5 text-gray-600 dark:text-gray-300" /></button>
            <span class="w-16 text-center text-xl font-bold text-gray-900 dark:text-white">{{ quantity }}</span>
            <button @click="increment" class="w-12 h-12 flex items-center justify-center rounded-xl hover:bg-white dark:hover:bg-gray-700 hover:shadow-sm transition-all duration-200 active:scale-90"><Plus class="w-5 h-5 text-gray-600 dark:text-gray-300" /></button>
          </div>
          
          <button 
            @click="addToCart"
            class="flex-grow w-full py-4 px-8 rounded-2xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-lg shadow-xl shadow-primary-600/20 active:scale-95 transition-all flex items-center justify-center gap-3 group"
          >
            <ShoppingCart class="w-6 h-6 transition-transform group-hover:-translate-y-1" />
            <span>Ajouter au Panier - {{ (product.price * quantity).toLocaleString() }} DA</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Toast Notification -->
    <Toast 
      v-if="showToast" 
      :message="`${quantity}x ${product?.name} ajouté au panier !`" 
      @close="showToast = false" 
    />
  </div>
</template>
