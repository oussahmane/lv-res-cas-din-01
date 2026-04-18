<script setup>
import { ref, onMounted } from 'vue'
import { getCategories, getProducts } from '../api'
import ProductCard from '../components/products/ProductCard.vue'
import { ChevronRight, Utensils, Star, Clock, ShieldCheck } from 'lucide-vue-next'

const categories = ref([])
const featuredProducts = ref([])
const isLoading = ref(true)

onMounted(async () => {
  try {
    const [categoriesRes, productsRes] = await Promise.all([
      getCategories(),
      getProducts()
    ])
    categories.value = categoriesRes.data.data
    // Just take the first 6 as featured for now
    featuredProducts.value = productsRes.data.data.slice(0, 6)
  } catch (error) {
    console.error('Error fetching data:', error)
  } finally {
    isLoading.value = false
  }
})
</script>

<template>
  <div class="space-y-16 animate-in fade-in duration-500">
    <!-- Hero Section -->
    <section class="relative h-[500px] rounded-3xl overflow-hidden bg-gray-900 group">
      <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" alt="Hero Background" class="absolute inset-0 w-full h-full object-cover opacity-60 scale-105 transition-transform duration-[10s] group-hover:scale-100">
      <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent flex items-center px-12">
        <div class="max-w-xl space-y-6">
          <span class="inline-block px-4 py-1.5 rounded-full bg-primary-600/20 text-primary-400 text-xs font-bold uppercase tracking-widest border border-primary-600/30">Saveurs Authentiques</span>
          <h1 class="text-5xl md:text-6xl font-extrabold text-white leading-tight">Cuisine Gourmet, Livrée ou sur Place.</h1>
          <p class="text-gray-300 text-lg">Découvrez la finesse de la cuisine méditerranéenne et algérienne, préparée avec des ingrédients locaux et une touche de passion.</p>
          <div class="flex gap-4 pt-4">
            <a href="#menu" class="btn-primary flex items-center gap-2 px-8 py-3 rounded-xl font-bold">
              Explorer Notre Menu
              <ChevronRight class="w-5 h-5" />
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Categories Section -->
    <section id="menu" class="space-y-6">
      <div class="flex items-end justify-between">
        <div class="space-y-1">
          <h2 class="text-3xl font-extrabold tracking-tight">Parcourir par Catégorie</h2>
          <p class="text-gray-500 dark:text-gray-400">Trouvez exactement ce dont vous avez envie aujourd'hui.</p>
        </div>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
        <router-link 
          v-for="category in categories" 
          :key="category.id" 
          :to="`/category/${category.id}`"
          class="group bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 p-6 rounded-2xl flex flex-col items-center gap-3 transition-all duration-300 hover:shadow-xl hover:shadow-primary-600/10 hover:-translate-y-1"
        >
          <div class="w-16 h-16 rounded-full bg-primary-50 dark:bg-primary-950/30 flex items-center justify-center transition-transform duration-300 group-hover:rotate-12">
            <template v-if="category.name.toLowerCase() === 'pizza'"><Utensils class="w-8 h-8 text-primary-600" /></template>
            <template v-else-if="category.name.toLowerCase() === 'burger'"><Utensils class="w-8 h-8 text-primary-600" /></template>
            <template v-else><Utensils class="w-8 h-8 text-primary-600" /></template>
          </div>
          <span class="font-bold text-gray-900 dark:text-white">{{ category.name }}</span>
          <span class="text-[10px] text-gray-400 uppercase tracking-widest font-medium">{{ category.products_count || 0 }} articles</span>
        </router-link>
      </div>
    </section>

    <!-- Features Section -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-8 py-8 border-y border-gray-100 dark:border-gray-800 transition-colors">
      <div class="flex gap-4 items-start">
        <div class="p-3 rounded-2xl bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600"><Star class="w-6 h-6" /></div>
        <div class="space-y-1">
          <h4 class="font-bold">Qualité Premium</h4>
          <p class="text-sm text-gray-500 line-clamp-2">Uniquement les ingrédients les plus frais et locaux dans chaque plat.</p>
        </div>
      </div>
      <div class="flex gap-4 items-start">
        <div class="p-3 rounded-2xl bg-blue-100 dark:bg-blue-900/30 text-blue-600"><Clock class="w-6 h-6" /></div>
        <div class="space-y-1">
          <h4 class="font-bold">Livraison Rapide</h4>
          <p class="text-sm text-gray-500 line-clamp-2">Faim ? Nous aurons votre repas chaud et prêt en moins de 30 minutes.</p>
        </div>
      </div>
      <div class="flex gap-4 items-start">
        <div class="p-3 rounded-2xl bg-green-100 dark:bg-green-900/30 text-green-600"><ShieldCheck class="w-6 h-6" /></div>
        <div class="space-y-1">
          <h4 class="font-bold">Processus Hygiénique</h4>
          <p class="text-sm text-gray-500 line-clamp-2">Protocoles sanitaires stricts suivis de la cuisine à votre porte.</p>
        </div>
      </div>
    </section>

    <!-- Featured Products Section -->
    <section class="space-y-8">
      <div class="flex items-end justify-between">
        <div class="space-y-1">
          <h2 class="text-3xl font-extrabold tracking-tight">Nos Plats Signature</h2>
          <p class="text-gray-500 dark:text-gray-400">Les favoris incontournables de notre cuisine.</p>
        </div>
      </div>

      <div v-if="isLoading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <div v-for="i in 4" :key="i" class="h-80 bg-gray-100 dark:bg-gray-800 rounded-3xl animate-pulse"></div>
      </div>
      
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <ProductCard v-for="product in featuredProducts" :key="product.id" :product="product" />
      </div>

      <div class="text-center pt-8">
        <router-link to="/category/all" class="inline-flex items-center gap-2 font-bold text-primary-600 hover:text-primary-700 transition-colors py-2 px-4 rounded-xl border border-primary-600/20 hover:bg-primary-50 dark:hover:bg-primary-950/20 shadow-sm transition-all duration-300">
          Voir Tous les Produits
          <ChevronRight class="w-5 h-5 transition-transform group-hover:translate-x-1" />
        </router-link>
      </div>
    </section>
  </div>
</template>
