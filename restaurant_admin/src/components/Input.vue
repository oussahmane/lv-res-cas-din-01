<template>
  <div class="space-y-1.5 overflow-hidden">
    <label v-if="label" class="block text-sm font-medium text-slate-700 select-none">
      {{ label }}
    </label>
    <div class="relative group">
      <div v-if="$slots.icon" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">
        <slot name="icon"></slot>
      </div>
      <input
        :type="type"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        :placeholder="placeholder"
        :class="[
          'w-full px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all shadow-xs',
          $slots.icon ? 'pl-10' : '',
          error ? 'border-red-300 ring-red-100 ring-4' : '',
          className
        ]"
      />
    </div>
    <p v-if="error" class="text-xs font-medium text-red-500 mt-1 select-none">
      {{ error }}
    </p>
  </div>
</template>

<script setup>
defineProps({
  modelValue: [String, Number],
  label: String,
  type: { type: String, default: 'text' },
  placeholder: String,
  error: String,
  className: String,
});

defineEmits(['update:modelValue']);
</script>
