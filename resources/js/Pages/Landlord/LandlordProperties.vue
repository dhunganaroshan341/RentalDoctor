<script setup>
import DashboardLayout from '@/Layouts/AdminLayout.vue';
import { Head, usePage, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const { props } = usePage();

// Example properties list (replace with backend props)
const properties = ref(props.properties ?? [
    { id: 1, title: 'Cozy Apartment', location: 'Kathmandu', price: 1200, roomsAvailable: 2 },
    { id: 2, title: 'Downtown Flat', location: 'Pokhara', price: 1500, roomsAvailable: 1 },
    { id: 3, title: 'Luxury Villa', location: 'Lalitpur', price: 3000, roomsAvailable: 3 },
]);
</script>

<template>
  <Head title="My Properties" />

  <DashboardLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">My Properties</h2>
        <Link
          href="/landlord/properties/create"
          class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700"
        >
          Add New Property
        </Link>
      </div>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

        <div v-if="properties.length === 0" class="text-gray-600 text-center p-6 bg-white rounded shadow">
          No properties yet. Click "Add New Property" to get started.
        </div>

        <div v-for="property in properties" :key="property.id" class="bg-white p-4 rounded shadow flex justify-between items-center">
          <div>
            <h3 class="text-lg font-semibold">{{ property.title }}</h3>
            <p class="text-gray-600">{{ property.location }}</p>
            <p class="text-gray-700 font-bold mt-1">₹{{ property.price }}/month</p>
            <p class="text-gray-600">Rooms Available: {{ property.roomsAvailable }}</p>
          </div>
          <div class="space-x-2">
            <Link
              :href="`/landlord/properties/${property.id}/edit`"
              class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600"
            >
              Edit
            </Link>
            <button
              @click="alert(`Delete property ${property.id}`)"
              class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700"
            >
              Delete
            </button>
          </div>
        </div>

      </div>
    </div>
  </DashboardLayout>
</template>
