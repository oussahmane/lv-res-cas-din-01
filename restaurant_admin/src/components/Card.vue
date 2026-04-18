<template>
  <div 
    class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition-shadow duration-300"
    :class="className"
  >
    <!-- Header -->
    <div v-if="title || $slots.header" class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <slot name="header">
        <h3 v-if="title" class="text-base font-semibold text-slate-900">{{ title }}</h3>
        <p v-if="subtitle" class="text-xs text-slate-500 mt-0.5">{{ subtitle }}</p>
      </slot>
      <slot name="header-right"></slot>
    </div>

    <!-- Body -->
    <div :class="[noPadding ? '' : 'px-5 py-5']">
      <slot></slot>
    </div>

    <!-- Footer -->
    <div v-if="$slots.footer" class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
      <slot name="footer"></slot>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: String,
  subtitle: String,
  noPadding: Boolean,
  className: String,
});
</script>
