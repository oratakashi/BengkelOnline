<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-end items-center mb-6">
      <button
        @click="showAddModal = true"
        class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors shadow-md hover:shadow-lg flex items-center gap-2"
      >
        <i data-feather="plus" class="w-5 h-5"></i>
        <span>Tambah Karyawan</span>
      </button>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
      <div v-if="loading" class="p-8 text-center text-gray-500">
        Memuat data...
      </div>
      <div v-else-if="users.length === 0" class="p-8 text-center text-gray-500">
        Belum ada karyawan.
      </div>
      <table v-else class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Dibuat</th>
            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm text-gray-600">{{ user.email }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span
                :class="getRoleClass(user.role)"
                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
              >
                {{ user.role }}
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
              {{ formatDate(user.created_at) }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
              <button
                @click="editUser(user)"
                class="text-blue-600 hover:text-blue-900 font-medium"
              >
                Edit
              </button>
              <button
                @click="confirmDelete(user)"
                class="text-red-600 hover:text-red-900 font-medium"
              >
                Hapus
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Add/Edit Modal -->
    <div
      v-if="showAddModal || showEditModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
      @click.self="closeModals"
    >
      <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 space-y-6">
        <div class="flex justify-between items-center">
          <h3 class="text-2xl font-bold text-gray-900">
            {{ showEditModal ? 'Edit Karyawan' : 'Tambah Karyawan' }}
          </h3>
          <button
            @click="closeModals"
            class="text-gray-400 hover:text-gray-600 text-2xl"
          >
            ×
          </button>
        </div>

        <form @submit.prevent="showEditModal ? updateUser() : createUser()" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Nama lengkap"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="email@example.com"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Password {{ showEditModal ? '(Kosongkan jika tidak diubah)' : '' }}
            </label>
            <input
              v-model="form.password"
              type="password"
              :required="!showEditModal"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Minimal 6 karakter"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
            <select
              v-model="form.role"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="karyawan">Karyawan</option>
              <option value="admin">Admin</option>
            </select>
          </div>

          <div v-if="formError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
            {{ formError }}
          </div>

          <div class="flex space-x-3 pt-4">
            <button
              type="button"
              @click="closeModals"
              class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="submitting"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
            >
              {{ submitting ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
      @click.self="showDeleteModal = false"
    >
      <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 space-y-6">
        <div class="text-center">
          <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
            <i data-feather="alert-circle" class="w-7 h-7 text-red-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus Karyawan?</h3>
          <p class="text-gray-600">
            Apakah Anda yakin ingin menghapus <strong>{{ userToDelete?.name }}</strong>?
            Tindakan ini tidak dapat dibatalkan.
          </p>
        </div>

        <div class="flex space-x-3">
          <button
            @click="showDeleteModal = false"
            class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors"
          >
            Batal
          </button>
          <button
            @click="deleteUser"
            :disabled="deleting"
            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
          >
            {{ deleting ? 'Menghapus...' : 'Hapus' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import feather from 'feather-icons';

const users = ref([]);
const loading = ref(false);
const showAddModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const submitting = ref(false);
const deleting = ref(false);
const formError = ref('');
const userToDelete = ref(null);
const editingUser = ref(null);

const form = ref({
  name: '',
  email: '',
  password: '',
  role: 'karyawan',
});

const fetchUsers = async () => {
  loading.value = true;
  try {
    const res = await fetch('/api/users', {
      credentials: 'same-origin',
    });
    if (res.ok) {
      users.value = await res.json();
      nextTick(() => {
        feather.replace();
      });
    }
  } catch (e) {
    console.error('Error fetching users:', e);
  } finally {
    loading.value = false;
  }
};

const createUser = async () => {
  submitting.value = true;
  formError.value = '';

  try {
    const res = await fetch('/api/users', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      credentials: 'same-origin',
      body: JSON.stringify(form.value),
    });

    const data = await res.json();

    if (!res.ok) {
      formError.value = data.message || 'Gagal menambahkan karyawan';
      return;
    }

    await fetchUsers();
    closeModals();
    alert('Karyawan berhasil ditambahkan!');
  } catch (e) {
    console.error('Error creating user:', e);
    formError.value = 'Terjadi kesalahan saat menambahkan karyawan';
  } finally {
    submitting.value = false;
  }
};

const editUser = (user) => {
  editingUser.value = user;
  form.value = {
    name: user.name,
    email: user.email,
    password: '',
    role: user.role,
  };
  showEditModal.value = true;
};

const updateUser = async () => {
  submitting.value = true;
  formError.value = '';

  try {
    const payload = { ...form.value };
    if (!payload.password) {
      delete payload.password;
    }

    const res = await fetch(`/api/users/${editingUser.value.id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      credentials: 'same-origin',
      body: JSON.stringify(payload),
    });

    const data = await res.json();

    if (!res.ok) {
      formError.value = data.message || 'Gagal mengupdate karyawan';
      return;
    }

    await fetchUsers();
    closeModals();
    alert('Karyawan berhasil diupdate!');
  } catch (e) {
    console.error('Error updating user:', e);
    formError.value = 'Terjadi kesalahan saat mengupdate karyawan';
  } finally {
    submitting.value = false;
  }
};

const confirmDelete = (user) => {
  userToDelete.value = user;
  showDeleteModal.value = true;
};

const deleteUser = async () => {
  deleting.value = true;

  try {
    const res = await fetch(`/api/users/${userToDelete.value.id}`, {
      method: 'DELETE',
      credentials: 'same-origin',
    });

    if (!res.ok) {
      alert('Gagal menghapus karyawan');
      return;
    }

    await fetchUsers();
    showDeleteModal.value = false;
    userToDelete.value = null;
    alert('Karyawan berhasil dihapus!');
  } catch (e) {
    console.error('Error deleting user:', e);
    alert('Terjadi kesalahan saat menghapus karyawan');
  } finally {
    deleting.value = false;
  }
};

const closeModals = () => {
  showAddModal.value = false;
  showEditModal.value = false;
  formError.value = '';
  editingUser.value = null;
  form.value = {
    name: '',
    email: '',
    password: '',
    role: 'karyawan',
  };
};

const getRoleClass = (role) => {
  return role === 'admin'
    ? 'bg-purple-100 text-purple-800'
    : 'bg-blue-100 text-blue-800';
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

onMounted(() => {
  fetchUsers();
  nextTick(() => {
    feather.replace();
  });
});
</script>

