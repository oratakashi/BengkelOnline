<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2 flex items-center justify-center gap-3">
          <i data-feather="tool" class="w-10 h-10"></i>
          Bengkel Online
        </h1>
        <p class="text-gray-600">Pesan Servis Kendaraan Anda</p>
      </div>

      <!-- Main Card -->
      <div class="bg-white rounded-2xl shadow-xl p-8 mb-4">
        <!-- Success State - Show Transaction Details -->
        <div v-if="bookingSuccess && createdTransaksi" class="space-y-6">
          <div class="text-center mb-6">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
              <i data-feather="check-circle" class="w-10 h-10 text-green-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Pemesanan Berhasil!</h2>
            <p class="text-gray-600">Berikut adalah detail pemesanan Anda</p>
          </div>

          <!-- Transaction Details -->
          <div class="space-y-4">
            <div class="bg-blue-50 p-6 rounded-lg border-2 border-blue-200 text-center">
              <div class="text-sm text-blue-600 mb-2 font-medium">Kode Transaksi / No. Antrian</div>
              <div class="text-3xl font-bold text-blue-900 mb-2">{{ createdTransaksi.no_antrian }}</div>
              <div class="text-xs text-blue-600">Simpan kode ini untuk mengecek status transaksi</div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">Nama Pelanggan</div>
                <div class="font-semibold text-gray-900">{{ createdTransaksi.nama_pelanggan }}</div>
              </div>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">No. Telepon</div>
                <div class="font-semibold text-gray-900">{{ createdTransaksi.no_telepon }}</div>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">Jenis Kendaraan</div>
                <div class="font-semibold text-gray-900">{{ createdTransaksi.jenis_kendaraan }}</div>
              </div>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">Plat Nomor</div>
                <div class="font-semibold text-gray-900">{{ createdTransaksi.plat_nomor }}</div>
              </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
              <div class="text-sm text-gray-600 mb-1">Tanggal Servis</div>
              <div class="font-semibold text-gray-900">{{ formatDate(createdTransaksi.tanggal_servis) }}</div>
            </div>

            <div v-if="createdTransaksi.notes" class="bg-amber-50 p-4 rounded-lg border border-amber-200">
              <div class="text-sm text-amber-800 mb-1 font-medium">Catatan Pelanggan</div>
              <div class="text-gray-900">{{ createdTransaksi.notes }}</div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
              <div class="text-sm text-gray-600 mb-2">Layanan yang Dipilih</div>
              <ul class="space-y-2">
                <li
                  v-for="layanan in createdTransaksi.layanans"
                  :key="layanan.id"
                  class="flex justify-between items-center"
                >
                  <span class="text-gray-900">{{ layanan.nama }}</span>
                  <span class="font-semibold text-gray-900">{{ formatCurrency(layanan.harga) }}</span>
                </li>
              </ul>
            </div>

            <div v-if="createdTransaksi.spareparts && createdTransaksi.spareparts.length > 0" class="bg-orange-50 p-4 rounded-lg border border-orange-200">
              <div class="text-sm text-orange-800 mb-2 font-medium">Sparepart yang Diganti</div>
              <ul class="space-y-2">
                <li
                  v-for="sparepart in createdTransaksi.spareparts"
                  :key="sparepart.id"
                  class="flex justify-between items-center text-sm"
                >
                  <span class="text-gray-900">{{ sparepart.nama_sparepart }} ({{ sparepart.quantity }}x)</span>
                  <span class="font-semibold text-gray-900">{{ formatCurrency(sparepart.subtotal) }}</span>
                </li>
              </ul>
            </div>

            <div class="bg-blue-50 p-4 rounded-lg border-2 border-blue-200">
              <div class="flex justify-between items-center">
                <span class="text-lg font-semibold text-gray-900">Total Harga</span>
                <span class="text-2xl font-bold text-blue-600">{{ formatCurrency(createdTransaksi.total_harga) }}</span>
              </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
              <div class="flex items-start space-x-3">
                <i data-feather="info" class="w-6 h-6 text-yellow-600 flex-shrink-0"></i>
                <div class="text-sm text-yellow-800">
                  <p class="font-semibold mb-1">Catatan Penting:</p>
                  <ul class="list-disc list-inside space-y-1">
                    <li>Datang sesuai tanggal yang dipilih</li>
                    <li>Bawa kode transaksi untuk check-in</li>
                    <li>Pembayaran dilakukan di tempat</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="space-y-3">
            <button
              @click="downloadPDF"
              :disabled="downloadingPDF"
              class="w-full bg-green-600 text-white py-3 rounded-lg font-medium hover:bg-green-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed flex items-center justify-center space-x-2"
            >
              <i data-feather="download" class="w-5 h-5"></i>
              <span>{{ downloadingPDF ? 'Mengunduh...' : 'Download PDF' }}</span>
            </button>
            <button
              @click="resetForm"
              class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors"
            >
              Buat Pesanan Baru
            </button>
          </div>
        </div>

        <!-- Booking Form -->
        <div v-else class="space-y-6">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">Form Pemesanan Servis</h2>

          <form @submit.prevent="submitBooking" class="space-y-5">
            <!-- Nama Pelanggan -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Nama Lengkap <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.nama_pelanggan"
                type="text"
                required
                placeholder="Masukkan nama lengkap"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>

            <!-- No Telepon -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                No. Telepon (WhatsApp) <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.no_telepon"
                type="tel"
                required
                placeholder="Contoh: 08123456789"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>

            <!-- Jenis Kendaraan & Plat Nomor -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Jenis Kendaraan <span class="text-red-500">*</span>
                </label>
                <select
                  v-model="form.jenis_kendaraan"
                  required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                  <option value="">Pilih Jenis</option>
                  <option value="Motor">Motor</option>
                  <option value="Mobil">Mobil</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Plat Nomor <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.plat_nomor"
                  type="text"
                  required
                  placeholder="Contoh: B 1234 XYZ"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent uppercase"
                />
              </div>
            </div>

            <!-- Tanggal Servis -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Tanggal Servis <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.tanggal_servis"
                type="date"
                required
                :min="minDate"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
              <p class="text-xs text-gray-500 mt-1">Pilih tanggal minimal H+1</p>
            </div>

            <!-- Catatan/Notes -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Catatan Tambahan (Opsional)
              </label>
              <textarea
                v-model="form.notes"
                rows="3"
                placeholder="Contoh: Mobil sering bunyi aneh saat di rem, mohon dicek juga..."
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
              ></textarea>
              <p class="text-xs text-gray-500 mt-1">Tambahkan informasi tambahan jika ada keluhan khusus</p>
            </div>

            <!-- Layanan -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-3">
                Pilih Layanan Servis <span class="text-red-500">*</span>
              </label>
              <div v-if="loadingLayanan" class="text-gray-500">Memuat layanan...</div>
              <div v-else-if="!form.jenis_kendaraan" class="text-gray-500 bg-yellow-50 border border-yellow-200 p-3 rounded-lg flex items-center gap-2">
                <i data-feather="alert-triangle" class="w-5 h-5 text-yellow-600"></i>
                <span>Silakan pilih jenis kendaraan terlebih dahulu</span>
              </div>
              <div v-else-if="filteredLayanans.length === 0" class="text-gray-500 bg-red-50 border border-red-200 p-3 rounded-lg">
                Tidak ada layanan tersedia untuk {{ form.jenis_kendaraan }}
              </div>
              <div v-else class="space-y-2 max-h-64 overflow-y-auto border border-gray-200 rounded-lg p-3">
                <label
                  v-for="layanan in filteredLayanans"
                  :key="`${form.jenis_kendaraan}-${layanan.id}`"
                  class="flex items-start space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors"
                  :class="{ 'bg-blue-50 border-blue-300': form.layanan_ids.includes(layanan.id) }"
                >
                  <input
                    type="checkbox"
                    :value="layanan.id"
                    v-model="form.layanan_ids"
                    class="mt-1 h-5 w-5 text-blue-600 rounded focus:ring-blue-500"
                  />
                  <div class="flex-1">
                    <div class="font-medium text-gray-900">{{ layanan.nama }}</div>
                    <div class="text-sm text-gray-600">{{ layanan.deskripsi }}</div>
                    <div class="text-sm font-semibold text-blue-600 mt-1">{{ formatCurrency(layanan.harga) }}</div>
                  </div>
                </label>
              </div>
              <p class="text-xs text-gray-500 mt-2">
                Menampilkan layanan untuk {{ form.jenis_kendaraan || 'semua jenis kendaraan' }}
              </p>
            </div>

            <!-- Total Estimasi -->
            <div v-if="form.layanan_ids.length > 0" class="bg-blue-50 p-4 rounded-lg border-2 border-blue-200">
              <div class="flex justify-between items-center">
                <span class="text-lg font-semibold text-gray-900">Estimasi Total</span>
                <span class="text-2xl font-bold text-blue-600">{{ formatCurrency(calculateTotal()) }}</span>
              </div>
            </div>

            <!-- Error Message -->
            <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
              {{ error }}
            </div>

            <!-- Submit Button -->
            <button
              type="submit"
              :disabled="submitting || form.layanan_ids.length === 0"
              class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
            >
              {{ submitting ? 'Memproses...' : 'Buat Pesanan' }}
            </button>
          </form>
        </div>
      </div>

      <!-- Footer Links -->
      <div class="text-center space-y-2">
        <button
          v-if="!bookingSuccess"
          @click="$emit('go-to-check-status')"
          class="text-gray-600 hover:text-gray-900 font-medium text-sm underline block"
        >
          Sudah punya kode? Cek Status Transaksi
        </button>
        <button
          @click="$emit('go-to-login')"
          class="text-gray-600 hover:text-gray-900 font-medium text-sm underline block"
        >
          Login sebagai Karyawan
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch, nextTick } from 'vue';
import feather from 'feather-icons';

const emit = defineEmits(['go-to-login', 'go-to-check-status']);

// Form data
const form = ref({
  nama_pelanggan: '',
  no_telepon: '',
  jenis_kendaraan: '',
  plat_nomor: '',
  tanggal_servis: '',
  layanan_ids: [],
  notes: '',
});

// State
const layanans = ref([]);
const loadingLayanan = ref(false);
const submitting = ref(false);
const error = ref('');
const bookingSuccess = ref(false);
const createdTransaksi = ref(null);
const downloadingPDF = ref(false);

// Minimum date is tomorrow
const minDate = computed(() => {
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  return tomorrow.toISOString().split('T')[0];
});

// Filter layanan based on vehicle type
const filteredLayanans = computed(() => {
  if (!form.value.jenis_kendaraan) {
    return [];
  }

  return layanans.value.filter(layanan => {
    return layanan.jenis_kendaraan === 'Semua' ||
           layanan.jenis_kendaraan === form.value.jenis_kendaraan;
  });
});

// Fetch available services
const fetchLayanan = async () => {
  loadingLayanan.value = true;
  try {
    const res = await fetch('/api/layanan', {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
      },
    });
    if (res.ok) {
      layanans.value = await res.json();
    }
  } catch (e) {
    console.error('Error fetching layanan:', e);
  } finally {
    loadingLayanan.value = false;
  }
};

// Watch vehicle type changes to clear selected services
watch(() => form.value.jenis_kendaraan, (newValue, oldValue) => {
  if (oldValue && newValue !== oldValue) {
    // Filter out any selected services that don't match the new vehicle type
    const filteredIds = layanans.value
      .filter(l => l.jenis_kendaraan === 'Semua' || l.jenis_kendaraan === newValue)
      .map(l => l.id);

    form.value.layanan_ids = form.value.layanan_ids.filter(id => filteredIds.includes(id));
  }
});

// Calculate total price
const calculateTotal = () => {
  return form.value.layanan_ids.reduce((total, id) => {
    const layanan = layanans.value.find(l => l.id === id);
    if (layanan && layanan.harga) {
      const harga = typeof layanan.harga === 'string' ? parseFloat(layanan.harga) : layanan.harga;
      return total + harga;
    }
    return total;
  }, 0);
};

// Submit booking
const submitBooking = async () => {
  if (form.value.layanan_ids.length === 0) {
    error.value = 'Silakan pilih minimal 1 layanan';
    return;
  }

  submitting.value = true;
  error.value = '';

  try {
    const res = await fetch('/api/transaksi', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify(form.value),
    });

    const data = await res.json();

    if (!res.ok) {
      error.value = data.message || 'Gagal membuat pesanan';
      return;
    }

    createdTransaksi.value = data.data;
    bookingSuccess.value = true;
  } catch (e) {
    console.error('Error creating booking:', e);
    error.value = 'Terjadi kesalahan saat membuat pesanan';
  } finally {
    submitting.value = false;
  }
};

// Download PDF
const downloadPDF = async () => {
  if (!createdTransaksi.value) return;

  downloadingPDF.value = true;
  try {
    const res = await fetch(`/api/transaksi/${createdTransaksi.value.id}/pdf`, {
      method: 'GET',
    });

    if (!res.ok) {
      alert('Gagal mengunduh PDF');
      return;
    }

    const blob = await res.blob();
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `Transaksi-${createdTransaksi.value.no_antrian}.pdf`;
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
  } catch (e) {
    console.error('Error downloading PDF:', e);
    alert('Gagal mengunduh PDF');
  } finally {
    downloadingPDF.value = false;
  }
};

// Reset form
const resetForm = () => {
  form.value = {
    nama_pelanggan: '',
    no_telepon: '',
    jenis_kendaraan: '',
    plat_nomor: '',
    tanggal_servis: '',
    layanan_ids: [],
    notes: '',
  };
  bookingSuccess.value = false;
  createdTransaksi.value = null;
  error.value = '';
};

// Format currency
const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(value);
};

// Format date
const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

onMounted(() => {
  fetchLayanan();
  nextTick(() => {
    feather.replace();
  });
});

// Watch for bookingSuccess to replace icons
watch(bookingSuccess, () => {
  nextTick(() => {
    feather.replace();
  });
});
</script>

