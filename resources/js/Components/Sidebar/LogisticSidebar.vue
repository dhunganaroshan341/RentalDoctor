<template>
  <div class="w-64 h-full bg-white border-r shadow-lg p-4 space-y-4">
    <h2 class="text-xl font-bold mb-4">Admin Panel</h2>

    <nav class="flex flex-col space-y-2">
      <a href="/dashboard" class="hover:bg-gray-200 p-2 rounded">Dashboard</a>
      <a href="/admin/users" class="hover:bg-gray-200 p-2 rounded">Manage Users</a>
      <a href="/admin/properties" class="hover:bg-gray-200 p-2 rounded">Manage Properties</a>
      <a href="/admin/bookings" class="hover:bg-gray-200 p-2 rounded">Manage Bookings</a>
      <a href="/admin/logistics" class="hover:bg-gray-200 p-2 rounded">Logistics Control</a>
      <a href="/admin/settings" class="hover:bg-gray-200 p-2 rounded">System Settings</a>
    </nav>
  </div>
</template>
