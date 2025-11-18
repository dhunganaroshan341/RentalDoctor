<script setup>
defineProps({
  landlord: Object
});
</script>

<template>
  <div class="bg-white shadow rounded-lg p-4">
    <h3 class="text-lg font-semibold">{{ landlord.name }}</h3>
    <p class="text-gray-600">Rating: {{ landlord.rating }} ⭐</p>
    <p class="text-gray-600">Total Reviews: {{ landlord.totalReviews }}</p>
  </div>
</template>
