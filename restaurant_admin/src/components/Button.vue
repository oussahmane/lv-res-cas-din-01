<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    :class="[
      'inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-offset-2',
      variant === 'primary' ? 'bg-primary text-white hover:bg-orange-600 focus:ring-primary/50 shadow-sm' : '',
      variant === 'secondary' ? 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 focus:ring-slate-200 shadow-xs' : '',
      variant === 'danger' ? 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500/50 shadow-sm' : '',
      variant === 'ghost' ? 'text-slate-600 hover:bg-slate-100 focus:ring-slate-200' : '',
      (disabled || loading) ? 'opacity-50 cursor-not-allowed grayscale' : '',
      block ? 'w-full' : '',
      className
    ]"
  >
    <slot name="icon-left"></slot>
    <span v-if="loading" class="w-4 h-4 border-2 border-current border-t-transparent rounded-full animate-spin"></span>
    <slot v-else></slot>
    <slot name="icon-right"></slot>
  </button>
</template>

<script setup>
defineProps({
  type: { type: String, default: 'button' },
  variant: { type: String, default: 'primary' },
  disabled: Boolean,
  loading: Boolean,
  block: Boolean,
  className: String,
});
</script>
