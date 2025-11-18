<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const isSidebarOpen = ref(true);
const { props } = usePage();
const user = props.auth.user || null;

const toggleSidebar = () => {
  isSidebarOpen.value = !isSidebarOpen.value;
};
</script>

<template>
  <div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside v-show="isSidebarOpen" class="w-64 bg-white shadow-lg p-4 hidden md:block">
      <h2 class="text-xl font-bold mb-4">Filters</h2>
      <!-- Example filters -->
      <ul>
        <li class="mb-2 cursor-pointer hover:text-indigo-600">All Properties</li>
        <li class="mb-2 cursor-pointer hover:text-indigo-600">Nearby</li>
        <li class="mb-2 cursor-pointer hover:text-indigo-600">Top Rated</li>
      </ul>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col">
      <!-- Header -->
      <header class="flex items-center justify-between bg-white shadow p-4">
        <div class="flex items-center gap-4">
          <button @click="toggleSidebar" class="md:hidden px-2 py-1 bg-gray-200 rounded">
            Toggle Filters
          </button>
          <h1 class="text-2xl font-semibold">Tenant Feed</h1>
        </div>

        <div class="flex items-center gap-4">
          <!-- Show if user is logged in -->
          <template v-if="user">
            <span class="text-gray-700">Hello, {{ user.name }}</span>

            <!-- Post Property for landlords -->
            <Link
              v-if="user.role === 'landlord'"
              href="/landlord/properties/create"
              class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700"
            >
              Post Property
            </Link>

            <!-- Logout -->
           <form method="POST" action="/logout">
    <input type="hidden" name="_token" :value="props.csrf_token" />
    <button type="submit">Logout</button>
</form>

          </template>

          <!-- Show login/register if not logged in -->
          <template v-else>
            <Link
              href="/login"
              class="text-gray-700 hover:text-indigo-600"
            >
              Login
            </Link>
            <Link
              href="/register"
              class="text-gray-700 hover:text-indigo-600"
            >
              Register
            </Link>
          </template>
        </div>
      </header>

      <!-- Page content -->
      <main class="flex-1 overflow-auto p-6">
        <slot></slot>
      </main>
    </div>
  </div>
</template>
