<template>
  <div>
    <div class="mb-6 flex justify-end items-center">
      <button
        @click="showModal = true; resetForm()"
        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium flex items-center gap-2"
      >
        <i data-feather="plus" class="w-5 h-5"></i>
        <span>Tambah Layanan</span>
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      <p class="mt-4 text-gray-600">Memuat data...</p>
    </div>

    <!-- Layanan List -->
    <div v-else class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="layanan in layanans"
        :key="layanan.id"
        class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6"
      >
        <div class="flex justify-between items-start mb-4">
          <div class="flex-1">
            <h3 class="text-xl font-semibold text-gray-900">{{ layanan.nama }}</h3>
            <span
              class="inline-block px-3 py-1 mt-2 text-sm rounded-full"
              :class="getJenisKendaraanClass(layanan.jenis_kendaraan)"
            >
              {{ layanan.jenis_kendaraan }}
            </span>
          </div>
        </div>
        <p class="text-gray-600 mb-4 line-clamp-2">{{ layanan.deskripsi || 'Tidak ada deskripsi' }}</p>
        <div class="flex justify-between items-center">
          <span class="text-2xl font-bold text-blue-600">
            Rp {{ formatPrice(layanan.harga) }}
          </span>
          <div class="flex space-x-2">
            <button
              @click="editLayanan(layanan)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
              title="Edit"
            >
              ✏️
            </button>
            <button
              @click="deleteLayanan(layanan.id)"
              class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
              title="Hapus"
            >
              <i data-feather="trash-2" class="w-4 h-4"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Form -->
    <div
      v-if="showModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
      @click.self="showModal = false"
    >
      <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
        <h3 class="text-2xl font-bold mb-6 text-gray-900">
          {{ editMode ? 'Edit Layanan' : 'Tambah Layanan' }}
        </h3>
        <form @submit.prevent="saveLayanan">
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Nama Layanan</label>
              <input
                v-model="form.nama"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Contoh: Servis Motor"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
              <textarea
                v-model="form.deskripsi"
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Deskripsi layanan..."
              ></textarea>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
              <input
                v-model="form.harga"
                type="number"
                required
                min="0"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="50000"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kendaraan</label>
              <select
                v-model="form.jenis_kendaraan"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              >
                <option value="Motor">Motor</option>
                <option value="Mobil">Mobil</option>
                <option value="Semua">Semua</option>
              </select>
            </div>
          </div>
          <div class="flex space-x-3 mt-6">
            <button
              type="button"
              @click="showModal = false"
              class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
            >
              Batal
            </button>
            <button
              type="submit"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
            >
              {{ editMode ? 'Update' : 'Simpan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import axios from 'axios';
import feather from 'feather-icons';

const layanans = ref([]);
const loading = ref(true);
const showModal = ref(false);
const editMode = ref(false);
const form = ref({
  id: null,
  nama: '',
  deskripsi: '',
  harga: '',
  jenis_kendaraan: 'Semua'
});

const fetchLayanans = async () => {
  try {
    const response = await axios.get('/api/layanan');
    layanans.value = response.data;
    nextTick(() => {
      feather.replace();
    });
  } catch (error) {
    alert('Gagal memuat data layanan');
  } finally {
    loading.value = false;
  }
};

const saveLayanan = async () => {
  try {
    if (editMode.value) {
      await axios.put(`/api/layanan/${form.value.id}`, form.value);
      alert('Layanan berhasil diupdate!');
    } else {
      await axios.post('/api/layanan', form.value);
      alert('Layanan berhasil ditambahkan!');
    }
    showModal.value = false;
    fetchLayanans();
  } catch (error) {
    alert('Gagal menyimpan layanan: ' + (error.response?.data?.message || error.message));
  }
};

const editLayanan = (layanan) => {
  editMode.value = true;
  form.value = { ...layanan };
  showModal.value = true;
};

const deleteLayanan = async (id) => {
  if (!confirm('Yakin ingin menghapus layanan ini?')) return;
  try {
    await axios.delete(`/api/layanan/${id}`);
    alert('Layanan berhasil dihapus!');
    fetchLayanans();
  } catch (error) {
    alert('Gagal menghapus layanan');
  }
};

const resetForm = () => {
  editMode.value = false;
  form.value = {
    id: null,
    nama: '',
    deskripsi: '',
    harga: '',
    jenis_kendaraan: 'Semua'
  };
};

const formatPrice = (price) => {
  return new Intl.NumberFormat('id-ID').format(price);
};

const getJenisKendaraanClass = (jenis) => {
  const classes = {
    'Motor': 'bg-blue-100 text-blue-800',
    'Mobil': 'bg-green-100 text-green-800',
    'Semua': 'bg-purple-100 text-purple-800'
  };
  return classes[jenis] || 'bg-gray-100 text-gray-800';
};

onMounted(() => {
  fetchLayanans();
  nextTick(() => {
    feather.replace();
  });
});
</script>

