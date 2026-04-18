<script setup>
import { ref, onMounted, watch, computed } from 'vue'
import { useRoute } from 'vue-router'
import { getProducts, getCategories } from '../api'
import ProductCard from '../components/products/ProductCard.vue'
import { ChevronLeft, Filter, Search, Utensils } from 'lucide-vue-next'

const route = useRoute()
const products = ref([])
const categories = ref([])
const currentCategory = ref(null)
const isLoading = ref(true)
const searchQuery = ref('')

const fetchData = async () => {
  isLoading.value = true
  try {
    const categoryId = route.params.id === 'all' ? null : route.params.id
    const [productsRes, categoriesRes] = await Promise.all([
      getProducts(categoryId),
      getCategories()
    ])
    
    products.value = productsRes.data.data
    categories.value = categoriesRes.data.data
    
    if (categoryId) {
      currentCategory.value = categories.value.find(c => c.id == categoryId)
    } else {
      currentCategory.value = { name: 'All Products' }
    }
  } catch (error) {
    console.error('Error fetching data:', error)
  } finally {
    isLoading.value = false
  }
}

onMounted(fetchData)
watch(() => route.params.id, fetchData)

const filteredProducts = computed(() => {
  if (!searchQuery.value) return products.value
  return products.value.filter(p => 
    p.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    p.description?.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})
</script>

<template>
  <div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header/Breadcrumbs -->
    <header class="space-y-6">
      <router-link to="/" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-primary-600 transition-colors">
        <ChevronLeft class="w-4 h-4" />
        Retour à l'Accueil
      </router-link>
      
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-1">
          <h1 class="text-4xl font-extrabold tracking-tight">{{ currentCategory?.name }}</h1>
          <p class="text-gray-500 dark:text-gray-400">Découvrez nos délicieux articles dans cette catégorie.</p>
        </div>

        <!-- Search Bar -->
        <div class="relative w-full md:w-80">
          <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
          <input 
            v-model="searchQuery"
            type="text" 
            placeholder="Rechercher dans cette catégorie..." 
            class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-all"
          >
        </div>
      </div>
    </header>

    <div class="flex flex-col md:flex-row gap-10">
      <!-- Sidebar / Filters -->
      <aside class="w-full md:w-64 space-y-8">
        <div class="space-y-4">
          <div class="flex items-center gap-2 font-bold uppercase tracking-widest text-xs opacity-50">
            <Filter class="w-4 h-4" />
            Catégories
          </div>
          <div class="flex flex-col gap-1">
            <router-link 
              to="/category/all" 
              class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
              :class="route.params.id === 'all' ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800'"
            >
              Tous les Produits
            </router-link>
            <router-link 
              v-for="category in categories" 
              :key="category.id" 
              :to="`/category/${category.id}`"
              class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
              :class="route.params.id == category.id ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800'"
            >
              {{ category.name }}
            </router-link>
          </div>
        </div>
      </aside>

      <!-- Products Grid -->
      <div class="flex-grow">
        <div v-if="isLoading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="i in 6" :key="i" class="h-80 bg-gray-100 dark:bg-gray-800 rounded-3xl animate-pulse"></div>
        </div>
        
        <div v-else-if="filteredProducts.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
          <ProductCard v-for="product in filteredProducts" :key="product.id" :product="product" />
        </div>

        <div v-else class="text-center py-20 bg-gray-50 dark:bg-gray-900/50 rounded-3xl border-2 border-dashed border-gray-200 dark:border-gray-800">
          <div class="text-gray-400 mb-4 flex justify-center">
            <Utensils class="w-12 h-12 opacity-20" />
          </div>
          <h3 class="text-xl font-bold mb-2">Aucun produit trouvé</h3>
          <p class="text-gray-500">Nous n'avons trouvé aucun article correspondant à vos critères de recherche.</p>
          <button @click="searchQuery = ''" class="mt-4 text-primary-600 font-bold hover:underline">Effacer la recherche</button>
        </div>
      </div>
    </div>
  </div>
</template>
