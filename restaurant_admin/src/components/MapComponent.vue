<template>
  <div class="relative w-full h-[400px] rounded-xl overflow-hidden border border-slate-200">
    <div ref="mapContainer" class="w-full h-full z-0"></div>
    <div v-if="!lat || !lng" class="absolute inset-0 flex items-center justify-center bg-slate-50 text-slate-400 font-medium">
      {{ t.error_loading_map || 'Coordonnées non disponibles' }}
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import L from 'leaflet';
import t from '../utils/lang';

// Fix for Leaflet default icon issues in build tools
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIconRetina from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

let DefaultIcon = L.icon({
  iconUrl: markerIcon,
  iconRetinaUrl: markerIconRetina,
  shadowUrl: markerShadow,
  iconSize: [25, 41],
  iconAnchor: [12, 41],
  popupAnchor: [1, -34],
  tooltipAnchor: [16, -28],
  shadowSize: [41, 41]
});

L.Marker.prototype.options.icon = DefaultIcon;

const props = defineProps({
  lat: {
    type: [Number, String],
    required: true
  },
  lng: {
    type: [Number, String],
    required: true
  },
  address: {
    type: String,
    default: ''
  }
});

const mapContainer = ref(null);
let map = null;
let marker = null;

const initMap = () => {
  if (!mapContainer.value || !props.lat || !props.lng) return;

  const lat = parseFloat(props.lat);
  const lng = parseFloat(props.lng);

  if (isNaN(lat) || isNaN(lng)) return;

  map = L.map(mapContainer.value).setView([lat, lng], 15);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map);

  marker = L.marker([lat, lng]).addTo(map);
  
  if (props.address) {
    marker.bindPopup(props.address).openPopup();
  }
};

onMounted(() => {
  // Use a small timeout to ensure the container is rendered and has size
  setTimeout(() => {
    initMap();
  }, 100);
});

onUnmounted(() => {
  if (map) {
    map.remove();
  }
});

// Watch for changes in lat/lng to update map
watch([() => props.lat, () => props.lng], ([newLat, newLng]) => {
  if (map && newLat && newLng) {
    const lat = parseFloat(newLat);
    const lng = parseFloat(newLng);
    if (!isNaN(lat) && !isNaN(lng)) {
      map.setView([lat, lng], 15);
      if (marker) {
        marker.setLatLng([lat, lng]);
        if (props.address) {
          marker.getPopup().setContent(props.address);
        }
      }
    }
  }
});
</script>

<style>
/* Ensure the map container has a height */
.leaflet-container {
  height: 100%;
  width: 100%;
  z-index: 0;
}
</style>
