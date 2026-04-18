<script setup>
import { ref, computed, watch, nextTick, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '../stores/cart'
import { createOrder } from '../api'
import { CheckCircle2, AlertCircle, ShoppingBag, Send, Phone, MapPin, User, ChevronLeft, Navigation, Map as MapIcon, Type } from 'lucide-vue-next'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

// Fix Leaflet default icon issue
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
  iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
  shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

const cartStore = useCartStore()
const router = useRouter()

const deliveryMethod = ref('text') // 'text' | 'map'
const map = ref(null)
const marker = ref(null)
const mapContainer = ref(null)

const form = ref({
  customer_name: '',
  customer_phone: '',
  customer_address: '',
  latitude: null,
  longitude: null,
})

const errors = ref({})
const isSubmitting = ref(false)
const orderStatus = ref(null) // 'success' | 'error'

// Map Logic
const initMap = () => {
  if (map.value) return

  // Default center (Algiers)
  const defaultLat = 36.7538
  const defaultLng = 3.0588

  map.value = L.map('map-container').setView([defaultLat, defaultLng], 13)

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map.value)

  map.value.on('click', (e) => {
    setMarker(e.latlng.lat, e.latlng.lng)
  })

  // If user already has coordinates (maybe from GPS), set marker
  if (form.value.latitude && form.value.longitude) {
    setMarker(form.value.latitude, form.value.longitude)
  }
}

const setMarker = (lat, lng) => {
  if (marker.value) {
    marker.value.setLatLng([lat, lng])
  } else {
    marker.value = L.marker([lat, lng], { draggable: true }).addTo(map.value)
    marker.value.on('dragend', () => {
      const pos = marker.value.getLatLng()
      form.value.latitude = pos.lat
      form.value.longitude = pos.lng
      if (errors.value.location) delete errors.value.location
    })
  }
  form.value.latitude = lat
  form.value.longitude = lng
  map.value.panTo([lat, lng])
  if (errors.value.location) delete errors.value.location
}

const useCurrentPosition = () => {
  if (!navigator.geolocation) {
    alert("La géolocalisation n'est pas supportée par votre navigateur.")
    return
  }

  navigator.geolocation.getCurrentPosition(
    (position) => {
      const { latitude, longitude } = position.coords
      if (deliveryMethod.value === 'map') {
        setMarker(latitude, longitude)
      } else {
        form.value.latitude = latitude
        form.value.longitude = longitude
        alert("Position récupérée ! Basculez sur la carte pour la voir.")
      }
    },
    (error) => {
      console.error('Geolocation error:', error)
      alert("Impossible de récupérer votre position.")
    }
  )
}

// Watch for delivery method change to lazy load map
watch(deliveryMethod, async (newVal) => {
  if (newVal === 'map') {
    await nextTick()
    initMap()
    // Need to handle Leaflet's container invalidation
    setTimeout(() => {
      if (map.value) map.value.invalidateSize()
    }, 100)
  }
  // Clear method-specific errors when switching
  if (newVal === 'map' && errors.value.customer_address) delete errors.value.customer_address
  if (newVal === 'text' && errors.value.location) delete errors.value.location
})

// Clear errors on input
watch(() => form.value.customer_name, () => { if (errors.value.customer_name) delete errors.value.customer_name })
watch(() => form.value.customer_phone, () => { if (errors.value.customer_phone) delete errors.value.customer_phone })
watch(() => form.value.customer_address, () => { if (errors.value.customer_address) delete errors.value.customer_address })

onUnmounted(() => {
  if (map.value) {
    map.value.remove()
  }
})

const validateForm = () => {
  const newErrors = {}
  
  if (!form.value.customer_name) newErrors.customer_name = 'Le nom est requis'
  
  // Algerian Phone Validation
  const phonePattern = /^(05|06|07)[0-9]{8}$/
  if (!form.value.customer_phone) {
    newErrors.customer_phone = 'Le numéro de téléphone est requis'
  } else if (!phonePattern.test(form.value.customer_phone.replace(/\s/g, ''))) {
    newErrors.customer_phone = 'Numéro algérien invalide (doit commencer par 05, 06 ou 07)'
  }

  // Address/Map validation
  if (deliveryMethod.value === 'text' && !form.value.customer_address) {
    newErrors.customer_address = 'L\'adresse de livraison est requise'
  } else if (deliveryMethod.value === 'map' && (!form.value.latitude || !form.value.longitude)) {
    newErrors.location = 'Veuillez sélectionner un emplacement sur la carte'
  }

  errors.value = newErrors
  return Object.keys(newErrors).length === 0
}

const submitOrder = async () => {
  if (!validateForm()) return

  isSubmitting.value = true
  orderStatus.value = null

  try {
    const orderData = {
      ...form.value,
      items: cartStore.items.map(item => ({
        product_id: item.id,
        quantity: item.quantity
      }))
    }

    await createOrder(orderData)
    orderStatus.value = 'success'
    cartStore.clearCart()
    
    // Redirect home after 5 seconds
    setTimeout(() => {
      router.push('/')
    }, 5000)
  } catch (error) {
    console.error('Order failed:', error)
    orderStatus.value = 'error'
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors
    }
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <div class="max-w-2xl mx-auto space-y-10 animate-in fade-in duration-500">
    <header class="text-center space-y-4">
      <h1 class="text-4xl font-extrabold tracking-tight">Complétez Votre Commande</h1>
      <p class="text-gray-500 dark:text-gray-400">Remplissez vos coordonnées pour une livraison sans accroc.</p>
    </header>

    <!-- Success State -->
    <div v-if="orderStatus === 'success'" class="bg-green-50 dark:bg-green-900/10 border-2 border-green-500/20 rounded-[2rem] p-12 text-center space-y-6 animate-in zoom-in-95 duration-500">
      <div class="w-20 h-20 mx-auto bg-green-500 text-white rounded-full flex items-center justify-center shadow-lg shadow-green-500/20">
        <CheckCircle2 class="w-12 h-12" />
      </div>
      <div class="space-y-2">
        <h2 class="text-2xl font-extrabold text-green-900 dark:text-green-300">Commande Passée avec Succès !</h2>
        <p class="text-green-700 dark:text-green-400">Merci d'avoir choisi PexilioRestaurant. Nous avons reçu votre commande et nos chefs préparent déjà votre repas avec soin.</p>
      </div>
      <router-link to="/" class="btn-primary inline-block px-10 py-4 rounded-2xl font-bold transition-all hover:scale-105 active:scale-95 shadow-xl shadow-primary-600/20">Retour à l'Accueil</router-link>
    </div>

    <!-- Error State -->
    <div v-else-if="orderStatus === 'error'" class="bg-red-50 dark:bg-red-900/10 border-2 border-red-500/20 rounded-[2rem] p-8 flex items-center gap-6 animate-in shake duration-500">
      <div class="p-4 bg-red-100 text-red-600 rounded-2xl"><AlertCircle class="w-8 h-8" /></div>
      <div>
        <h3 class="font-bold text-red-900 dark:text-red-400">Oups ! Quelque chose s'est mal passé.</h3>
        <p class="text-sm text-red-700 dark:text-red-300/80">Nous n'avons pas pu traiter votre commande pour le moment. Veuillez vérifier votre connexion ou réessayer plus tard.</p>
        <button @click="orderStatus = null" class="mt-2 text-sm font-bold text-red-600 hover:underline">Réessayer</button>
      </div>
    </div>

    <!-- Form Section -->
    <div v-else class="bg-white dark:bg-gray-900 rounded-[2.5rem] border border-gray-100 dark:border-gray-800 shadow-xl p-6 md:p-10 space-y-8">
      <div class="flex items-center gap-4 text-gray-400 uppercase tracking-[0.2em] text-xs font-bold">
        <ShoppingBag class="w-5 h-5" />
        Détails de la Commande
      </div>

      <form @submit.prevent="submitOrder" class="space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Customer Name -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-300">
              <User class="w-4 h-4 opacity-50" /> Nom Complet
            </label>
            <input 
              v-model="form.customer_name"
              type="text" 
              placeholder="Mohamed Amine"
              class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-2 border-transparent focus:border-primary-500/30 focus:bg-white dark:focus:bg-gray-700 transition-all focus:outline-none"
              :class="{'border-red-500/50 bg-red-50/10': errors.customer_name}"
            >
            <p v-if="errors.customer_name" class="text-xs font-bold text-red-500 px-1">{{ errors.customer_name }}</p>
          </div>

          <!-- Customer Phone -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-300">
              <Phone class="w-4 h-4 opacity-50" /> Numéro de Téléphone (Algérien)
            </label>
            <input 
              v-model="form.customer_phone"
              type="tel" 
              placeholder="05 / 06 / 07XXXXXXXX"
              class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-2 border-transparent focus:border-primary-500/30 focus:bg-white dark:focus:bg-gray-700 transition-all focus:outline-none placeholder:opacity-30"
              :class="{'border-red-500/50 bg-red-50/10': errors.customer_phone}"
            >
            <p v-if="errors.customer_phone" class="text-xs font-bold text-red-500 px-1">{{ errors.customer_phone }}</p>
          </div>
        </div>

        <!-- Delivery Method Toggle -->
        <div class="space-y-4">
          <label class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
            <MapPin class="w-4 h-4 opacity-50" /> Mode de Sélection de l'Adresse
          </label>
          <div class="flex p-1.5 bg-gray-100 dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700">
            <button 
              type="button"
              @click="deliveryMethod = 'text'"
              class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl text-sm font-bold transition-all"
              :class="deliveryMethod === 'text' ? 'bg-white dark:bg-gray-700 text-primary-600 shadow-sm' : 'text-gray-400 hover:text-gray-600'"
            >
              <Type class="w-4 h-4" />
              Saisir l'adresse
            </button>
            <button 
              type="button"
              @click="deliveryMethod = 'map'"
              class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl text-sm font-bold transition-all"
              :class="deliveryMethod === 'map' ? 'bg-white dark:bg-gray-700 text-primary-600 shadow-sm' : 'text-gray-400 hover:text-gray-600'"
            >
              <MapIcon class="w-4 h-4" />
              Choisir sur la carte
            </button>
          </div>
        </div>

        <!-- Delivery Address (Text) -->
        <div v-show="deliveryMethod === 'text'" class="space-y-4 animate-in fade-in duration-300">
          <textarea 
            v-model="form.customer_address"
            rows="3"
            placeholder="Entrez votre adresse complète, numéro d'appartement et toute instruction de livraison."
            class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-2 border-transparent focus:border-primary-500/30 focus:bg-white dark:focus:bg-gray-700 transition-all focus:outline-none resize-none"
            :class="{'border-red-500/50 bg-red-50/10': errors.customer_address}"
          ></textarea>
          <p v-if="errors.customer_address" class="text-xs font-bold text-red-500 px-1">{{ errors.customer_address }}</p>
          
          <button 
            type="button"
            @click="useCurrentPosition"
            class="w-full flex items-center justify-center gap-2 py-3 px-6 rounded-xl bg-primary-50 dark:bg-primary-900/20 text-primary-600 font-bold text-sm hover:bg-primary-100 transition-all border border-primary-200 dark:border-primary-800"
          >
            <Navigation class="w-4 h-4" />
            Récupérer ma position actuelle
          </button>
        </div>

        <!-- Map Selection -->
        <div v-show="deliveryMethod === 'map'" class="space-y-4 animate-in fade-in duration-300">
          <div class="relative group">
            <div id="map-container" class="h-[300px] md:h-[400px] w-full rounded-[2rem] border-2 border-gray-100 dark:border-gray-800 overflow-hidden shadow-inner z-10"></div>
            
            <button 
              type="button"
              @click="useCurrentPosition"
              class="absolute bottom-4 right-4 z-[400] p-4 bg-primary-600 text-white rounded-2xl shadow-xl hover:bg-primary-700 active:scale-95 transition-all"
              title="Utiliser ma position"
            >
              <Navigation class="w-6 h-6" />
            </button>
          </div>
          
          <div class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 text-xs text-gray-500">
            <MapIcon class="w-5 h-5 text-primary-500" />
            <p v-if="form.latitude && form.longitude">
              Position sélectionnée : <span class="font-bold text-gray-900 dark:text-white font-mono">{{ form.latitude.toFixed(6) }}, {{ form.longitude.toFixed(6) }}</span>
            </p>
            <p v-else>Cliquez sur la carte pour définir le lieu de livraison.</p>
          </div>
          <p v-if="errors.location" class="text-xs font-bold text-red-500 px-1">{{ errors.location }}</p>
        </div>

        <div class="pt-6 border-t border-gray-50 dark:border-gray-800 space-y-6">
          <div class="flex justify-between items-end">
            <span class="text-gray-500 font-bold uppercase tracking-widest text-[10px]">Total Général</span>
            <span class="text-3xl font-extrabold text-primary-600 font-mono tracking-tight">{{ cartStore.totalPrice.toLocaleString() }} DA</span>
          </div>

          <button 
            type="submit" 
            :disabled="isSubmitting"
            class="w-full py-5 rounded-2xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xl shadow-2xl shadow-primary-600/30 disabled:opacity-50 disabled:grayscale transition-all flex items-center justify-center gap-3 active:scale-95 group"
          >
            <template v-if="isSubmitting">
              <div class="w-6 h-6 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
              <span>Traitement en cours...</span>
            </template>
            <template v-else>
              <Send class="w-6 h-6 transition-transform group-hover:translate-x-1 group-hover:-translate-y-1" />
              <span>Passer Ma Commande</span>
            </template>
          </button>

          <router-link to="/cart" class="flex items-center justify-center gap-2 text-sm font-bold text-gray-400 hover:text-primary-600 transition-colors">
            <ChevronLeft class="w-4 h-4" />
            Retour au Panier
          </router-link>
        </div>
      </form>
    </div>
  </div>
</template>
