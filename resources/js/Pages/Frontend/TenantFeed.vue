<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import PropertyCard from '@/Components/PropertyCard.vue';
import { Head } from '@inertiajs/vue3';

// Example property feed (could be passed from controller)
const properties = [
  {
    id: 1,
    title: 'Cozy Apartment Downtown',
    description: '2 beds, 1 bath, 900 sqft.',
    price: 1200,
    image: 'https://via.placeholder.com/400x250',
  },
  {
    id: 2,
    title: 'Modern Studio Loft',
    description: 'Open space, 1 bath, 500 sqft.',
    price: 900,
    image: 'https://via.placeholder.com/400x250',
  },
  {
    id: 3,
    title: 'Luxury Villa',
    description: '5 beds, 4 baths, pool included.',
    price: 5000,
    image: 'https://via.placeholder.com/400x250',
  },
];
</script>

<template>
  <Head title="Tenant Feed" />

  <FrontendLayout>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <PropertyCard v-for="property in properties" :key="property.id" :property="property" />
    </div>
  </FrontendLayout>
</template>
