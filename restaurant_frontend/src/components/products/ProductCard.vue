<script setup>
import { ShoppingCart, Plus, Minus } from 'lucide-vue-next'
import { useCartStore } from '../../stores/cart'
import { ref } from 'vue'
import Toast from '../ui/Toast.vue'

const props = defineProps({
  product: {
    type: Object,
    required: true
  }
})

const cartStore = useCartStore()
const quantity = ref(1)
const showToast = ref(false)

const addToCart = () => {
  cartStore.addToCart(props.product, quantity.value)
  showToast.value = true
  // Optional: Reset quantity to 1 after adding to cart
  quantity.value = 1
}

const incrementQuantity = () => {
  quantity.value++
}

const decrementQuantity = () => {
  if (quantity.value > 1) {
    quantity.value--
  }
}
</script>

<template>
  <div class="group bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-800 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
    <!-- Product Image -->
    <router-link :to="`/product/${product.id}`" class="block relative overflow-hidden aspect-[4/3]">
      <img 
        :src="product.image || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" 
        :alt="product.name"
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
      >
      <div v-if="product.category" class="absolute top-2 left-2 bg-black/50 backdrop-blur-md text-white text-[10px] uppercase tracking-wider font-bold px-2 py-1 rounded-full">
        {{ product.category.name }}
      </div>
      <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300"></div>
    </router-link>

    <!-- Product Details -->
    <div class="p-4 space-y-3">
      <router-link :to="`/product/${product.id}`" class="block">
        <h3 class="text-gray-900 dark:text-white font-bold text-lg leading-tight hover:text-primary-600 transition-colors">{{ product.name }}</h3>
      </router-link>
      <p class="text-gray-500 dark:text-gray-400 text-xs line-clamp-2 leading-relaxed">
        {{ product.description || 'Delightful prepared dish using fresh local ingredients.' }}
      </p>

      <div class="flex items-center justify-between pt-2">
        <span class="text-primary-600 dark:text-primary-500 font-extrabold text-xl font-mono">{{ product.price.toLocaleString() }} DA</span>
        
        <!-- Add to Cart with Quantity -->
        <div class="flex flex-col items-end gap-2">
          <div class="flex items-center bg-gray-100 dark:bg-gray-800 rounded-lg p-1 scale-90 origin-right">
            <button @click="decrementQuantity" class="p-1 hover:text-primary-600 transition-colors"><Minus class="w-4 h-4" /></button>
            <span class="w-6 text-center text-sm font-medium">{{ quantity }}</span>
            <button @click="incrementQuantity" class="p-1 hover:text-primary-600 transition-colors"><Plus class="w-4 h-4" /></button>
          </div>
          <button 
            @click="addToCart" 
            class="flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-3 py-2 rounded-lg text-sm font-bold shadow-md shadow-primary-600/20 active:scale-95 transition-all"
          >
            <ShoppingCart class="w-4 h-4" />
            <span>Ajouter</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Toast Notification -->
    <Toast 
      v-if="showToast" 
      :message="`Ajouté au panier !`" 
      @close="showToast = false" 
    />
  </div>
</template>
