<script setup>
const props = defineProps({
  property: Object
});
</script>

<template>
  <div class="bg-white shadow rounded overflow-hidden">
    <img :src="property.image" class="w-full h-48 object-cover" alt="Property Image" />
    <div class="p-4">
      <h3 class="font-semibold text-lg">{{ property.title }}</h3>
      <p class="text-gray-600 mt-1">{{ property.description }}</p>
      <p class="mt-2 font-bold text-indigo-600">${{ property.price }}</p>
    </div>
  </div>
</template>
