<script setup>
import { Utensils, Github, Twitter, Instagram } from 'lucide-vue-next'
</script>

<template>
  <footer class="bg-white dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800 text-gray-600 dark:text-gray-400 py-12 px-4 transition-colors duration-200 mt-20">
    <div class="container mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
        <!-- Logo and About -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 text-primary-600 font-bold text-xl">
            <Utensils class="w-6 h-6" />
            <span>PexilioRestaurant</span>
          </div>
          <p class="text-sm leading-relaxed">
            Préparé fraîchement, avec des produits locaux et livré avec passion. L'expérience culinaire ultime pour les amateurs de bonne cuisine.
          </p>
          <div class="flex gap-4">
            <a href="#" class="hover:text-primary-600 transition-colors"><Twitter class="w-5 h-5" /></a>
            <a href="#" class="hover:text-primary-600 transition-colors"><Instagram class="w-5 h-5" /></a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="space-y-4">
          <h4 class="text-gray-900 dark:text-white font-semibold">Liens Rapides</h4>
          <ul class="space-y-2 text-sm">
            <li><router-link to="/" class="hover:text-primary-600 transition-colors">Menu</router-link></li>
            <li><router-link to="/cart" class="hover:text-primary-600 transition-colors">Suivi de commande</router-link></li>
            <li><a href="#" class="hover:text-primary-600 transition-colors">Avis</a></li>
            <li><a href="#" class="hover:text-primary-600 transition-colors">Contactez-nous</a></li>
          </ul>
        </div>

        <!-- Opening Hours -->
        <div class="space-y-4">
          <h4 class="text-gray-900 dark:text-white font-semibold">Horaires d'Ouverture</h4>
          <ul class="space-y-2 text-sm">
            <li class="flex justify-between"><span>Lun - Ven:</span> <span>10:00 - 22:00</span></li>
            <li class="flex justify-between"><span>Sam - Dim:</span> <span>09:00 - 23:00</span></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="space-y-4">
          <h4 class="text-gray-900 dark:text-white font-semibold">Contact</h4>
          <ul class="space-y-2 text-sm">
            <li>123 Rue Culinaire, Alger, Algérie</li>
            <li>+213 123 456 789</li>
            <li>pexilio.tech@gmail.com</li>
          </ul>
        </div>
      </div>

      <div class="border-t border-gray-100 dark:border-gray-900 mt-12 pt-8 text-center text-xs opacity-50">
        &copy; 2026 Pexilio Restaurant. Tous droits réservés.
      </div>
    </div>
  </footer>
</template>
