<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/AdminLayout.vue';

import TenantDashboard from '@/Pages/Dashboard/TenantDashboard.vue';
import LandlordDashboard from '@/Pages/Dashboard/LandlordDashboard.vue';
import LogisticDashboard from '@/Pages/Dashboard/LogisticDashboard.vue';
import AdminDashboard from './Dashboard/AdminDashboard.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const role = usePage().props.auth.user.role;

const DashboardComponent = {
  tenant: TenantDashboard,
  landlord: LandlordDashboard,
  logistic: LogisticDashboard,
  admin: AdminDashboard
  
}[role];
</script>

<template>
  <Head title="Dashboard" />

  <AdminLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ role.toUpperCase() }} Dashboard
      </h2>
    </template>

    <component :is="DashboardComponent" />
  </AdminLayout>
</template>
