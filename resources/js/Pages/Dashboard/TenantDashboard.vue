<script setup>
const stats = {
  bookings: 5,
  upcomingMoves: 2,
};
</script>

<template>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white p-4 shadow rounded">
      <h3 class="font-semibold text-gray-700">Bookings</h3>
      <p class="text-2xl">{{ stats.bookings }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
      <h3 class="font-semibold text-gray-700">Upcoming Moves</h3>
      <p class="text-2xl">{{ stats.upcomingMoves }}</p>
    </div>
  </div>
</template>
