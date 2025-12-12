<template>
  <div>
    <div class="mb-6 flex justify-end items-center">
      <button
        @click="showModal = true; resetForm()"
        class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium flex items-center gap-2"
      >
        <i data-feather="plus" class="w-5 h-5"></i>
        <span>Transaksi Baru</span>
      </button>
    </div>

    <!-- Filter -->
    <div class="mb-6 flex space-x-4">
      <button
        v-for="status in ['Semua', 'Menunggu', 'Proses', 'Selesai', 'Dibatalkan']"
        :key="status"
        @click="filterStatus = status"
        :class="[
          'px-4 py-2 rounded-lg font-medium transition-colors',
          filterStatus === status
            ? 'bg-blue-600 text-white'
            : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-300'
        ]"
      >
        {{ status }}
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      <p class="mt-4 text-gray-600">Memuat data...</p>
    </div>

    <!-- Transaksi List -->
    <div v-else class="space-y-4">
      <div
        v-for="transaksi in filteredTransaksis"
        :key="transaksi.id"
        class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6"
      >
        <div class="flex justify-between items-start mb-4">
          <div>
            <div class="flex items-center space-x-3 mb-2">
              <h3 class="text-xl font-semibold text-gray-900">{{ transaksi.nama_pelanggan }}</h3>
              <span
                class="px-3 py-1 text-sm rounded-full font-medium"
                :class="getStatusClass(transaksi.status)"
              >
                {{ transaksi.status }}
              </span>
            </div>
            <p class="text-gray-600">No. Antrian: <span class="font-semibold">{{ transaksi.no_antrian }}</span></p>
          </div>
          <div class="text-right">
            <p class="text-2xl font-bold text-green-600">Rp {{ formatPrice(transaksi.total_harga) }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ formatDate(transaksi.tanggal_transaksi) }}</p>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
          <div>
            <p class="text-gray-600">No. Telepon: <span class="font-medium text-gray-900">{{ transaksi.no_telepon }}</span></p>
            <p class="text-gray-600">Kendaraan: <span class="font-medium text-gray-900">{{ transaksi.jenis_kendaraan }}</span></p>
          </div>
          <div>
            <p class="text-gray-600">Plat Nomor: <span class="font-medium text-gray-900">{{ transaksi.plat_nomor }}</span></p>
          </div>
        </div>

        <div class="mb-4">
          <p class="text-sm font-medium text-gray-700 mb-2">Layanan:</p>
          <div class="flex flex-wrap gap-2">
            <span
              v-for="layanan in transaksi.layanans"
              :key="layanan.id"
              class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-sm"
            >
              {{ layanan.nama }}
            </span>
          </div>
        </div>

        <!-- Spareparts section -->
        <div v-if="transaksi.spareparts && transaksi.spareparts.length > 0" class="mb-4">
          <p class="text-sm font-medium text-gray-700 mb-2">Sparepart yang Diganti:</p>
          <div class="bg-orange-50 rounded-lg p-3">
            <table class="w-full text-sm">
              <thead>
                <tr class="border-b border-orange-200">
                  <th class="text-left py-1">Nama Sparepart</th>
                  <th class="text-center py-1">Qty</th>
                  <th class="text-right py-1">Harga</th>
                  <th class="text-right py-1">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="sp in transaksi.spareparts" :key="sp.id" class="border-b border-orange-100">
                  <td class="py-1">{{ sp.nama_sparepart }}</td>
                  <td class="text-center py-1">{{ sp.quantity }}</td>
                  <td class="text-right py-1">Rp {{ formatPrice(sp.harga_satuan) }}</td>
                  <td class="text-right py-1 font-semibold">Rp {{ formatPrice(sp.subtotal) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="flex space-x-2">
          <button
            @click="updateStatus(transaksi)"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm"
          >
            Update Status
          </button>
          <button
            v-if="transaksi.status === 'Proses'"
            @click="manageSpareparts(transaksi)"
            class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors text-sm flex items-center gap-2"
          >
            <i data-feather="settings" class="w-4 h-4"></i>
            Kelola Sparepart
          </button>
          <button
            @click="downloadPdf(transaksi.id)"
            class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm flex items-center gap-2"
          >
            <i data-feather="file-text" class="w-4 h-4"></i>
            Download PDF
          </button>
          <button
            @click="deleteTransaksi(transaksi.id)"
            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm"
          >
            Hapus
          </button>
        </div>
      </div>

      <div v-if="filteredTransaksis.length === 0" class="text-center py-12">
        <p class="text-gray-500 text-lg">Tidak ada transaksi</p>
      </div>
    </div>

    <!-- Modal Form Transaksi Baru -->
    <div
      v-if="showModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
      @click.self="showModal = false"
    >
      <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full p-6 max-h-[90vh] overflow-y-auto">
        <h3 class="text-2xl font-bold mb-6 text-gray-900">Transaksi Baru</h3>
        <form @submit.prevent="saveTransaksi">
          <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pelanggan</label>
                <input
                  v-model="form.nama_pelanggan"
                  type="text"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  placeholder="Nama lengkap"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                <input
                  v-model="form.no_telepon"
                  type="tel"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  placeholder="08xxx"
                />
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kendaraan</label>
                <select
                  v-model="form.jenis_kendaraan"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                >
                  <option value="">Pilih jenis</option>
                  <option value="Motor">Motor</option>
                  <option value="Mobil">Mobil</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Plat Nomor</label>
                <input
                  v-model="form.plat_nomor"
                  type="text"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  placeholder="B 1234 ABC"
                />
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Layanan</label>
              <div class="space-y-2 max-h-48 overflow-y-auto border border-gray-300 rounded-lg p-3">
                <label
                  v-for="layanan in availableLayanans"
                  :key="layanan.id"
                  class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded cursor-pointer"
                >
                  <input
                    type="checkbox"
                    :value="layanan.id"
                    v-model="form.layanan_ids"
                    class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
                  />
                  <div class="flex-1">
                    <p class="font-medium text-gray-900">{{ layanan.nama }}</p>
                    <p class="text-sm text-gray-500">
                      {{ layanan.jenis_kendaraan }} - Rp {{ formatPrice(layanan.harga) }}
                    </p>
                  </div>
                </label>
              </div>
            </div>
            <div v-if="form.layanan_ids.length > 0" class="bg-green-50 border border-green-200 rounded-lg p-4">
              <p class="text-sm font-medium text-gray-700 mb-2">Total yang dipilih:</p>
              <p class="text-2xl font-bold text-green-600">Rp {{ formatPrice(calculateTotal()) }}</p>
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
              class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
            >
              Simpan Transaksi
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Update Status -->
    <div
      v-if="showStatusModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
      @click.self="showStatusModal = false"
    >
      <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
        <h3 class="text-2xl font-bold mb-6 text-gray-900">Update Status</h3>
        <form @submit.prevent="saveStatus">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Status Transaksi</label>
            <select
              v-model="statusForm.status"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="Menunggu">Menunggu</option>
              <option value="Proses">Proses</option>
              <option value="Selesai">Selesai</option>
              <option value="Dibatalkan">Dibatalkan</option>
            </select>
          </div>
          <div class="flex space-x-3">
            <button
              type="button"
              @click="showStatusModal = false"
              class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
            >
              Batal
            </button>
            <button
              type="submit"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
            >
              Update
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Kelola Sparepart -->
    <div
      v-if="showSparepartModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
      @click.self="showSparepartModal = false"
    >
      <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full p-6 max-h-[90vh] overflow-y-auto">
        <h3 class="text-2xl font-bold mb-6 text-gray-900">Kelola Sparepart</h3>

        <!-- Form Tambah Sparepart -->
        <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6">
          <h4 class="font-semibold text-gray-900 mb-4">Tambah Sparepart Baru</h4>
          <form @submit.prevent="addSparepart" class="space-y-3">
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Sparepart</label>
                <input
                  v-model="sparepartForm.nama_sparepart"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                  placeholder="Contoh: Oli Mesin"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <input
                  v-model.number="sparepartForm.quantity"
                  type="number"
                  min="1"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                  placeholder="1"
                />
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Harga Satuan (Rp)</label>
              <input
                v-model.number="sparepartForm.harga_satuan"
                type="number"
                min="0"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                placeholder="50000"
              />
            </div>
            <button
              type="submit"
              class="w-full px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors"
            >
              + Tambah Sparepart
            </button>
          </form>
        </div>

        <!-- List Sparepart -->
        <div class="mb-6">
          <h4 class="font-semibold text-gray-900 mb-3">Daftar Sparepart</h4>
          <div v-if="currentSpareparts.length === 0" class="text-center py-8 text-gray-500">
            Belum ada sparepart yang ditambahkan
          </div>
          <div v-else class="space-y-2">
            <div
              v-for="sp in currentSpareparts"
              :key="sp.id"
              class="flex items-center justify-between bg-white border border-gray-200 rounded-lg p-3"
            >
              <div class="flex-1">
                <p class="font-medium text-gray-900">{{ sp.nama_sparepart }}</p>
                <p class="text-sm text-gray-600">
                  {{ sp.quantity }} x Rp {{ formatPrice(sp.harga_satuan) }} =
                  <span class="font-semibold text-orange-600">Rp {{ formatPrice(sp.subtotal) }}</span>
                </p>
              </div>
              <button
                @click="deleteSparepart(sp.id)"
                class="ml-3 px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition-colors text-sm"
              >
                Hapus
              </button>
            </div>
          </div>
        </div>

        <div class="flex justify-end">
          <button
            @click="showSparepartModal = false; fetchTransaksis()"
            class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors"
          >
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick, watch } from 'vue';
import axios from 'axios';
import feather from 'feather-icons';

const transaksis = ref([]);
const layanans = ref([]);
const loading = ref(true);
const showModal = ref(false);
const showStatusModal = ref(false);
const showSparepartModal = ref(false);
const filterStatus = ref('Semua');
const currentSpareparts = ref([]);

const form = ref({
  nama_pelanggan: '',
  no_telepon: '',
  jenis_kendaraan: '',
  plat_nomor: '',
  layanan_ids: []
});

const statusForm = ref({
  id: null,
  status: 'Menunggu'
});

const sparepartForm = ref({
  transaksi_id: null,
  nama_sparepart: '',
  quantity: 1,
  harga_satuan: 0
});

const filteredTransaksis = computed(() => {
  if (filterStatus.value === 'Semua') {
    return transaksis.value;
  }
  return transaksis.value.filter(t => t.status === filterStatus.value);
});

const availableLayanans = computed(() => {
  if (!form.value.jenis_kendaraan) return layanans.value;
  return layanans.value.filter(l =>
    l.jenis_kendaraan === form.value.jenis_kendaraan || l.jenis_kendaraan === 'Semua'
  );
});

const fetchTransaksis = async () => {
  try {
    const response = await axios.get('/api/transaksi');
    transaksis.value = response.data;
    nextTick(() => {
      feather.replace();
    });
  } catch (error) {
    alert('Gagal memuat data transaksi');
  } finally {
    loading.value = false;
  }
};

const fetchLayanans = async () => {
  try {
    const response = await axios.get('/api/layanan');
    layanans.value = response.data;
  } catch (error) {
    alert('Gagal memuat data layanan');
  }
};

const saveTransaksi = async () => {
  if (form.value.layanan_ids.length === 0) {
    alert('Pilih minimal 1 layanan!');
    return;
  }

  try {
    await axios.post('/api/transaksi', form.value);
    alert('Transaksi berhasil dibuat!');
    showModal.value = false;
    fetchTransaksis();
  } catch (error) {
    alert('Gagal menyimpan transaksi: ' + (error.response?.data?.message || error.message));
  }
};

const updateStatus = (transaksi) => {
  statusForm.value = {
    id: transaksi.id,
    status: transaksi.status
  };
  showStatusModal.value = true;
};

const saveStatus = async () => {
  try {
    await axios.put(`/api/transaksi/${statusForm.value.id}`, {
      status: statusForm.value.status
    });
    alert('Status berhasil diupdate!');
    showStatusModal.value = false;
    fetchTransaksis();
  } catch (error) {
    alert('Gagal update status');
  }
};

const deleteTransaksi = async (id) => {
  if (!confirm('Yakin ingin menghapus transaksi ini?')) return;
  try {
    await axios.delete(`/api/transaksi/${id}`);
    alert('Transaksi berhasil dihapus!');
    fetchTransaksis();
  } catch (error) {
    alert('Gagal menghapus transaksi');
  }
};

const downloadPdf = (id) => {
  window.open(`/api/transaksi/${id}/pdf`, '_blank');
};

const resetForm = () => {
  form.value = {
    nama_pelanggan: '',
    no_telepon: '',
    jenis_kendaraan: '',
    plat_nomor: '',
    layanan_ids: []
  };
};

const calculateTotal = () => {
  return layanans.value
    .filter(l => form.value.layanan_ids.includes(l.id))
    .reduce((sum, l) => sum + parseFloat(l.harga), 0);
};

const formatPrice = (price) => {
  return new Intl.NumberFormat('id-ID').format(price);
};

const formatDate = (date) => {
  return new Date(date).toLocaleString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};

const manageSpareparts = async (transaksi) => {
  sparepartForm.value.transaksi_id = transaksi.id;
  currentSpareparts.value = transaksi.spareparts || [];
  showSparepartModal.value = true;
  nextTick(() => {
    feather.replace();
  });
};

const addSparepart = async () => {
  try {
    const response = await axios.post('/api/spareparts', sparepartForm.value);
    alert('Sparepart berhasil ditambahkan!');

    // Refresh spareparts list
    const sparepartsResponse = await axios.get(`/api/spareparts?transaksi_id=${sparepartForm.value.transaksi_id}`);
    currentSpareparts.value = sparepartsResponse.data;

    // Reset form
    sparepartForm.value.nama_sparepart = '';
    sparepartForm.value.quantity = 1;
    sparepartForm.value.harga_satuan = 0;
  } catch (error) {
    alert('Gagal menambahkan sparepart: ' + (error.response?.data?.message || error.message));
  }
};

const deleteSparepart = async (id) => {
  if (!confirm('Yakin ingin menghapus sparepart ini?')) return;

  try {
    await axios.delete(`/api/spareparts/${id}`);
    alert('Sparepart berhasil dihapus!');

    // Refresh spareparts list
    const response = await axios.get(`/api/spareparts?transaksi_id=${sparepartForm.value.transaksi_id}`);
    currentSpareparts.value = response.data;
  } catch (error) {
    alert('Gagal menghapus sparepart');
  }
};

const getStatusClass = (status) => {
  const classes = {
    'Menunggu': 'bg-yellow-100 text-yellow-800',
    'Proses': 'bg-blue-100 text-blue-800',
    'Selesai': 'bg-green-100 text-green-800',
    'Dibatalkan': 'bg-red-100 text-red-800'
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

onMounted(() => {
  fetchTransaksis();
  fetchLayanans();
});
</script>

