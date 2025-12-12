<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="max-w-md w-full">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2 flex items-center justify-center gap-3">
          <i data-feather="tool" class="w-10 h-10"></i>
          Bengkel Online
        </h1>
        <p class="text-gray-600">Cek Status Transaksi Anda</p>
      </div>

      <!-- Main Card -->
      <div class="bg-white rounded-2xl shadow-xl p-8 mb-4">
        <!-- Search Form -->
        <div v-if="!transaksi" class="space-y-6">
          <div>
            <label for="kode" class="block text-sm font-medium text-gray-700 mb-2">
              Masukkan Kode Transaksi / No. Antrian
            </label>
            <input
              v-model="kodeTransaksi"
              type="text"
              id="kode"
              placeholder="Contoh: 202512070001"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              @keyup.enter="cariTransaksi"
            />
          </div>

          <button
            @click="cariTransaksi"
            :disabled="loading || !kodeTransaksi"
            class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
          >
            {{ loading ? 'Mencari...' : 'Cari Transaksi' }}
          </button>

          <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
            {{ error }}
          </div>
        </div>

        <!-- Transaction Detail -->
        <div v-else class="space-y-6">
          <div class="flex justify-between items-start mb-4">
            <h2 class="text-2xl font-bold text-gray-900">Detail Transaksi</h2>
            <button
              @click="resetForm"
              class="text-blue-600 hover:text-blue-700 font-medium text-sm"
            >
              ← Kembali
            </button>
          </div>

          <!-- Status Badge -->
          <div class="flex justify-center">
            <span
              :class="getStatusClass(transaksi.status)"
              class="px-4 py-2 rounded-full font-semibold text-sm"
            >
              {{ transaksi.status }}
            </span>
          </div>

          <!-- Info Grid -->
          <div class="space-y-4">
            <div class="bg-gray-50 p-4 rounded-lg">
              <div class="text-sm text-gray-600 mb-1">No. Antrian</div>
              <div class="text-lg font-bold text-gray-900">{{ transaksi.no_antrian }}</div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">Nama Pelanggan</div>
                <div class="font-semibold text-gray-900">{{ transaksi.nama_pelanggan }}</div>
              </div>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">No. Telepon</div>
                <div class="font-semibold text-gray-900">{{ transaksi.no_telepon }}</div>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">Jenis Kendaraan</div>
                <div class="font-semibold text-gray-900">{{ transaksi.jenis_kendaraan }}</div>
              </div>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-sm text-gray-600 mb-1">Plat Nomor</div>
                <div class="font-semibold text-gray-900">{{ transaksi.plat_nomor }}</div>
              </div>
            </div>

            <div v-if="transaksi.tanggal_servis" class="bg-gray-50 p-4 rounded-lg">
              <div class="text-sm text-gray-600 mb-1">Tanggal Servis</div>
              <div class="font-semibold text-gray-900">{{ formatDate(transaksi.tanggal_servis) }}</div>
            </div>

            <!-- Notes if exists -->
            <div v-if="transaksi.notes" class="bg-amber-50 p-4 rounded-lg border border-amber-200">
              <div class="text-sm text-amber-800 mb-2 font-medium flex items-center gap-2">
                <i data-feather="file-text" class="w-4 h-4"></i>
                Catatan Pelanggan
              </div>
              <div class="text-gray-900 whitespace-pre-wrap">{{ transaksi.notes }}</div>
            </div>

            <!-- Layanan List -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <div class="text-sm text-gray-600 mb-2">Layanan yang Dipilih</div>
              <ul class="space-y-2">
                <li
                  v-for="layanan in transaksi.layanans"
                  :key="layanan.id"
                  class="flex justify-between items-center"
                >
                  <span class="text-gray-900">{{ layanan.nama }}</span>
                  <span class="font-semibold text-gray-900">{{ formatCurrency(layanan.harga) }}</span>
                </li>
              </ul>
            </div>

            <!-- Spareparts List -->
            <div v-if="transaksi.spareparts && transaksi.spareparts.length > 0" class="bg-orange-50 p-4 rounded-lg border border-orange-200">
              <div class="text-sm text-orange-800 mb-2 font-medium flex items-center gap-2">
                <i data-feather="settings" class="w-4 h-4"></i>
                Sparepart yang Diganti
              </div>
              <ul class="space-y-2">
                <li
                  v-for="sparepart in transaksi.spareparts"
                  :key="sparepart.id"
                  class="flex justify-between items-center text-sm"
                >
                  <span class="text-gray-900">{{ sparepart.nama_sparepart }} ({{ sparepart.quantity }}x)</span>
                  <span class="font-semibold text-gray-900">{{ formatCurrency(sparepart.subtotal) }}</span>
                </li>
              </ul>
            </div>

            <!-- Total -->
            <div class="bg-blue-50 p-4 rounded-lg border-2 border-blue-200">
              <div class="flex justify-between items-center">
                <span class="text-lg font-semibold text-gray-900">Total Harga</span>
                <span class="text-2xl font-bold text-blue-600">{{ formatCurrency(transaksi.total_harga) }}</span>
              </div>
            </div>

            <!-- Date -->
            <div class="text-center text-sm text-gray-500">
              Tanggal Pemesanan: {{ formatDate(transaksi.tanggal_transaksi) }}
            </div>
          </div>

          <!-- Download PDF Button -->
          <button
            @click="downloadPDF"
            :disabled="downloadingPDF"
            class="w-full bg-green-600 text-white py-3 rounded-lg font-medium hover:bg-green-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed flex items-center justify-center space-x-2"
          >
            <i data-feather="download" class="w-5 h-5"></i>
            <span>{{ downloadingPDF ? 'Mengunduh...' : 'Download PDF' }}</span>
          </button>
        </div>
      </div>

      <!-- Footer Links -->
      <div class="text-center space-y-2">
        <button
          @click="$emit('back-to-booking')"
          class="text-gray-600 hover:text-gray-900 font-medium text-sm underline block"
        >
          ← Kembali ke Halaman Pemesanan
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
import { ref, nextTick, watch } from 'vue';
import feather from 'feather-icons';

const kodeTransaksi = ref('');
const transaksi = ref(null);
const loading = ref(false);
const error = ref('');
const downloadingPDF = ref(false);

const cariTransaksi = async () => {
  if (!kodeTransaksi.value.trim()) {
    error.value = 'Silakan masukkan kode transaksi';
    return;
  }

  loading.value = true;
  error.value = '';

  try {
    // Try to search by no_antrian
    const res = await fetch(`/api/transaksi/by-code/${encodeURIComponent(kodeTransaksi.value)}`, {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
      },
    });

    if (!res.ok) {
      if (res.status === 404) {
        error.value = 'Transaksi tidak ditemukan. Periksa kembali kode transaksi Anda.';
      } else {
        error.value = 'Terjadi kesalahan saat mencari transaksi.';
      }
      return;
    }

    transaksi.value = await res.json();
    nextTick(() => {
      feather.replace();
    });
  } catch (e) {
    console.error('Error:', e);
    error.value = 'Terjadi kesalahan saat mencari transaksi.';
  } finally {
    loading.value = false;
  }
};

// Replace icons on mount
import { onMounted } from 'vue';
onMounted(() => {
  nextTick(() => {
    feather.replace();
  });
});

const resetForm = () => {
  transaksi.value = null;
  kodeTransaksi.value = '';
  error.value = '';
};

const downloadPDF = async () => {
  if (!transaksi.value) return;

  downloadingPDF.value = true;
  try {
    const res = await fetch(`/api/transaksi/${transaksi.value.id}/pdf`, {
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
    a.download = `Transaksi-${transaksi.value.no_antrian}.pdf`;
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

const getStatusClass = (status) => {
  const classes = {
    'Menunggu': 'bg-yellow-100 text-yellow-800',
    'Proses': 'bg-blue-100 text-blue-800',
    'Selesai': 'bg-green-100 text-green-800',
    'Dibatalkan': 'bg-red-100 text-red-800',
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(value);
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleString('id-ID', {
    dateStyle: 'long',
    timeStyle: 'short',
  });
};
</script>

