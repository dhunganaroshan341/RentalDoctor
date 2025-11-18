<script setup>
import { ref } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';

const { props } = usePage();
const role = props.auth.user.role;

const menuItems = ref([
  {
    name: 'Dashboard',
    route: {
      tenant: 'tenant.dashboard',
      landlord: 'landlord.dashboard',
      logistic: 'logistic.dashboard',
      admin: 'admin.dashboard',
    }[role],
  },
  ...(role === 'tenant'
    ? [
        { name: 'My Bookings', route: 'tenant.bookings' },
        { name: 'Profile', route: 'profile.edit' },
      ]
    : []),
  ...(role === 'landlord'
    ? [
        { name: 'Properties', route: 'landlord.properties' },
        { name: 'Profile', route: 'profile.edit' },
      ]
    : []),
  ...(role === 'logistic'
    ? [
        { name: 'Requests', route: 'logistic.requests' },
        { name: 'Profile', route: 'profile.edit' },
      ]
    : []),
  ...(role === 'admin'
    ? [
        { name: 'Manage Users', route: 'admin.users' },
        { name: 'Settings', route: 'admin.settings' },
      ]
    : []),
]);
</script>

<template>
  <aside class="w-64 bg-white shadow-lg flex-shrink-0 hidden md:flex flex-col">
    <div class="p-4 border-b border-gray-200 font-bold text-lg">
      {{ role | capitalize }} Menu
    </div>
    <nav class="flex-1 px-2 py-4 space-y-1">
      <Link
        v-for="item in menuItems"
        :key="item.name"
        :href="route(item.route)"
        class="block px-4 py-2 rounded hover:bg-indigo-500 hover:text-white transition-colors"
      >
        {{ item.name }}
      </Link>
       <div>
    <Link
      href="/logout"
      method="post"
      as="button"
      class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600"
    >
      Logout
    </Link>
  </div>
    </nav>
  </aside>
</template>

<style scoped>
/* optional: smooth hover effect handled by Tailwind classes */
</style>
