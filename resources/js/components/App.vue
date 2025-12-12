<template>
  <div class="min-h-screen">
    <!-- Public Booking Page (Landing Page) -->
    <PublicBookingPage
      v-if="currentPage === 'booking' && !isAuthenticated"
      @go-to-login="currentPage = 'login'"
      @go-to-check-status="currentPage = 'check-status'"
    />

    <!-- Public Check Status Page -->
    <PublicTransaksiPage
      v-else-if="currentPage === 'check-status' && !isAuthenticated"
      @go-to-login="currentPage = 'login'"
      @back-to-booking="currentPage = 'booking'"
    />

    <!-- Login Page for Staff -->
    <LoginPage
      v-else-if="currentPage === 'login' && !isAuthenticated"
      @login-success="handleLoginSuccess"
      @back-to-public="currentPage = 'booking'"
    />

    <!-- Dashboard Internal (Authenticated) -->
    <div v-else class="flex h-screen bg-gray-100">
      <!-- Sidebar -->
      <aside class="w-64 bg-white shadow-lg flex flex-col">
        <!-- Sidebar Header -->
        <div class="p-6 border-b border-gray-200">
          <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
            <i data-feather="tool" class="w-6 h-6 text-blue-600"></i>
            <span>Bengkel Online</span>
          </h1>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 p-4 space-y-2">
          <button
            @click="activeTab = 'transaksi'"
            :class="[
              'w-full flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors text-left',
              activeTab === 'transaksi'
                ? 'bg-blue-600 text-white shadow-md'
                : 'text-gray-700 hover:bg-gray-100'
            ]"
          >
            <i data-feather="clipboard" class="w-5 h-5"></i>
            <span>Transaksi</span>
          </button>

          <button
            @click="activeTab = 'layanan'"
            :class="[
              'w-full flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors text-left',
              activeTab === 'layanan'
                ? 'bg-blue-600 text-white shadow-md'
                : 'text-gray-700 hover:bg-gray-100'
            ]"
          >
            <i data-feather="list" class="w-5 h-5"></i>
            <span>Layanan</span>
          </button>

          <button
            v-if="currentUser?.role === 'admin'"
            @click="activeTab = 'users'"
            :class="[
              'w-full flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors text-left',
              activeTab === 'users'
                ? 'bg-blue-600 text-white shadow-md'
                : 'text-gray-700 hover:bg-gray-100'
            ]"
          >
            <i data-feather="users" class="w-5 h-5"></i>
            <span>Karyawan</span>
          </button>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-gray-200">
          <div class="flex items-center gap-3 mb-3 px-2">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
              <i data-feather="user" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900 truncate">{{ currentUser?.name }}</p>
              <p class="text-xs text-gray-500 capitalize">{{ currentUser?.role }}</p>
            </div>
          </div>
          <button
            @click="handleLogout"
            class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg font-medium transition-colors text-white bg-red-600 hover:bg-red-700"
          >
            <i data-feather="log-out" class="w-4 h-4"></i>
            <span>Logout</span>
          </button>
        </div>
      </aside>

      <!-- Main Content Area -->
      <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Navbar -->
        <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6">
          <div class="flex items-center gap-4">
            <h2 class="text-xl font-semibold text-gray-800">
              <span v-if="activeTab === 'transaksi'">Manajemen Transaksi</span>
              <span v-else-if="activeTab === 'layanan'">Manajemen Layanan</span>
              <span v-else-if="activeTab === 'users'">Manajemen Karyawan</span>
            </h2>
          </div>
          <div class="flex items-center gap-3">
            <span class="text-sm text-gray-600">{{ new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
          </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-6">
          <TransaksiPage v-if="activeTab === 'transaksi'" />
          <LayananPage v-else-if="activeTab === 'layanan'" />
          <UserPage v-else-if="activeTab === 'users' && currentUser?.role === 'admin'" />
        </main>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import feather from 'feather-icons';
import TransaksiPage from './TransaksiPage.vue';
import LayananPage from './LayananPage.vue';
import UserPage from './UserPage.vue';
import LoginPage from './LoginPage.vue';
import PublicTransaksiPage from './PublicTransaksiPage.vue';
import PublicBookingPage from './PublicBookingPage.vue';

const isAuthenticated = ref(false);
const currentUser = ref(null);
const activeTab = ref('transaksi');
const currentPage = ref('booking'); // 'booking', 'check-status', or 'login'

// Check authentication status on mount
onMounted(async () => {
  try {
    const res = await fetch('/api/auth/user', {
      credentials: 'same-origin',
    });
    if (res.ok) {
      currentUser.value = await res.json();
      isAuthenticated.value = true;
    }
  } catch (e) {
    // User not authenticated
    isAuthenticated.value = false;
  }

  // Initialize feather icons
  nextTick(() => {
    feather.replace();
  });
});

// Watch for tab changes to reinitialize icons
import { watch } from 'vue';
watch([activeTab, isAuthenticated, currentPage], () => {
  nextTick(() => {
    feather.replace();
  });
});

// Handle successful login
const handleLoginSuccess = (user) => {
  currentUser.value = user;
  isAuthenticated.value = true;
  currentPage.value = 'booking';
};

// Handle logout
const handleLogout = async () => {
  try {
    await fetch('/api/logout', {
      method: 'POST',
      credentials: 'same-origin',
    });
    currentUser.value = null;
    isAuthenticated.value = false;
    currentPage.value = 'booking';
    activeTab.value = 'transaksi';
  } catch (e) {
    console.error('Logout failed', e);
  }
};
</script>
