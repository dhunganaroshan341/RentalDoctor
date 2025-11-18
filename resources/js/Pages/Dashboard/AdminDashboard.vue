<script setup>
import { Link } from '@inertiajs/vue3';

const stats = {
  totalUsers: 120,
  landlords: 14,
  tenants: 82,
  logisticPartners: 5,
  properties: 45,
  bookings: 231,
};

// Reusable admin actions
const adminControls = [
  { label: "Manage Users", href: "/admin/users" },
  { label: "Manage Properties", href: "/admin/properties" },
  { label: "Manage Bookings", href: "/admin/bookings" },
  { label: "Manage Logistics", href: "/admin/logistics" },
  { label: "System Settings", href: "/admin/settings" },
];
</script>

<template>
  <div class="space-y-6">

    <!-- Stats Section -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="bg-white p-6 shadow rounded">
        <h3 class="text-gray-600 font-medium">Total Users</h3>
        <p class="text-3xl font-bold mt-1">{{ stats.totalUsers }}</p>
      </div>

      <div class="bg-white p-6 shadow rounded">
        <h3 class="text-gray-600 font-medium">Landlords</h3>
        <p class="text-3xl font-bold mt-1">{{ stats.landlords }}</p>
      </div>

      <div class="bg-white p-6 shadow rounded">
        <h3 class="text-gray-600 font-medium">Tenants</h3>
        <p class="text-3xl font-bold mt-1">{{ stats.tenants }}</p>
      </div>

      <div class="bg-white p-6 shadow rounded">
        <h3 class="text-gray-600 font-medium">Logistic Partners</h3>
        <p class="text-3xl font-bold mt-1">{{ stats.logisticPartners }}</p>
      </div>

      <div class="bg-white p-6 shadow rounded">
        <h3 class="text-gray-600 font-medium">Total Properties</h3>
        <p class="text-3xl font-bold mt-1">{{ stats.properties }}</p>
      </div>

      <div class="bg-white p-6 shadow rounded">
        <h3 class="text-gray-600 font-medium">Total Bookings</h3>
        <p class="text-3xl font-bold mt-1">{{ stats.bookings }}</p>
      </div>
    </div>

    <!-- Admin Control Panel -->
    <div class="bg-white p-6 shadow rounded">
      <h3 class="text-xl font-semibold text-gray-700 mb-4">Admin Controls</h3>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <Link
          v-for="(item, index) in adminControls"
          :key="index"
          :href="item.href"
          class="p-4 bg-gray-50 border rounded shadow hover:bg-gray-100 transition"
        >
          {{ item.label }}
        </Link>
      </div>
    </div>

  </div>
</template>
