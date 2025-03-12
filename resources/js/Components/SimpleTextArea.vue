<template>
  <div class="space-y-2">
    <label
      v-if="label"
      class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
      :for="id"
    >
      {{ label }}
    </label>
    <textarea
      v-bind="$attrs"
      :id="id"
      :placeholder="placeholder"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
      class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background 
            file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground 
            placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50 
            h-24 resize-none"
    ></textarea>
  </div>
</template>

<script setup>
defineProps({
  label: String,
  id: String,
  placeholder: String,
  modelValue: String
});

defineEmits(["update:modelValue"]);
</script>
