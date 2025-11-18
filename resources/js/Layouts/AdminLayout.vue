<script setup>
import { ref, computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3'; // ✅ import Link

import TenantSidebar from '@/Components/Sidebar/TenantSidebar.vue';
import LandlordSidebar from '@/Components/Sidebar/LandlordSidebar.vue';
import LogisticSidebar from '@/Components/Sidebar/LogisticSidebar.vue';
import AdminSidebar from '@/Components/Sidebar/AdminSidebar.vue';

const isSidebarOpen = ref(true);
const { props } = usePage();
const role = props.auth.user.role;
const userName = props.auth.user.name;

const toggleSidebar = () => {
  isSidebarOpen.value = !isSidebarOpen.value;
};

const sidebarComponent = computed(() => {
  return {
    tenant:    TenantSidebar,
    landlord:  LandlordSidebar,
    logistic:  LogisticSidebar,
    admin: AdminSidebar,
  }[role];
});
</script>

<template>
  <div class="flex h-screen bg-gray-100">

    <!-- Sidebar -->
    <component
      :is="sidebarComponent"
      v-show="isSidebarOpen"
      class="bg-white shadow-lg"
    />

    <!-- Main content -->
    <div class="flex-1 flex flex-col">

      <!-- Header -->
     <header class="flex justify-between items-center bg-white shadow p-4">
  <!-- Left: toggle + user -->
  <div class="flex items-center gap-3">
    <button
      @click="toggleSidebar"
      class="md:hidden px-2 py-1 bg-gray-200 rounded"
    >
      Toggle
    </button>
    <span class="font-semibold text-lg">Welcome, {{ userName }}</span>
  </div>

  <!-- Right: logout -->
  <div class="flex items-center gap-2">
    <Link
      href="/logout"
      method="post"
      as="button"
      class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600"
    >
      Logout
    </Link>
  </div>
</header>


      <!-- Page content -->
      <main class="flex-1 overflow-auto p-6">
        <slot name="header"></slot>
        <slot></slot>
      </main>

    </div>
  </div>
</template>
