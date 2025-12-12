<template>
  <div class="flex flex-col items-center justify-center min-h-screen bg-gray-50">
    <div class="w-full max-w-md p-8 bg-white rounded-lg shadow-md">
      <div class="flex items-center justify-between mb-6">
        <button
          @click="$emit('back-to-public')"
          class="text-blue-600 hover:text-blue-700 font-medium text-sm"
        >
          ← Kembali
        </button>
        <h2 class="text-2xl font-bold text-gray-800">Login Karyawan</h2>
        <div class="w-16"></div>
      </div>
      <form @submit.prevent="login">
        <div class="mb-4">
          <label class="block text-gray-700 mb-2">Email</label>
          <input v-model="email" type="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required />
        </div>
        <div class="mb-6">
          <label class="block text-gray-700 mb-2">Password</label>
          <input v-model="password" type="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required />
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">Login</button>
      </form>
      <div v-if="error" class="mt-4 text-red-500 text-center">{{ error }}</div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const emit = defineEmits(['login-success', 'back-to-public']);
const email = ref('');
const password = ref('');
const error = ref('');

const login = async () => {
  error.value = '';
  try {
    const res = await fetch('/api/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      credentials: 'same-origin',
      body: JSON.stringify({ email: email.value, password: password.value })
    });

    const data = await res.json();

    if (!res.ok) {
      error.value = data.message || 'Email atau password salah';
      return;
    }

    // Emit event untuk memberitahu parent component bahwa login berhasil
    emit('login-success', data.user);
  } catch (e) {
    error.value = 'Terjadi kesalahan. Silakan coba lagi.';
  }
};
</script>

<style scoped>
</style>
