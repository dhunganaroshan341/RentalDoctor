<script setup>
defineProps({
  reviews: Array
});
</script>

<template>
  <div class="space-y-4">
    <div v-for="review in reviews" :key="review.id" class="bg-white shadow rounded p-4">
      <div class="flex justify-between">
        <span class="font-semibold">{{ review.user }}</span>
        <span>{{ review.rating }} ⭐</span>
      </div>
      <p class="mt-1 text-gray-600">{{ review.comment }}</p>
    </div>
  </div>
</template>
