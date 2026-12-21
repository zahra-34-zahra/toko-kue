<script setup>
import { reactive, ref, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'

const cartItems = ref([])

const form = reactive({
  nama: '',
  tanggal: ''
})

// Ambil data keranjang asli dari localStorage saat halaman dimuat
onMounted(() => {
  try {
    const savedCart = localStorage.getItem('cart')
    if (savedCart) {
      cartItems.value = JSON.parse(savedCart)
    }
  } catch (e) {
    cartItems.value = []
  }
})

const sendToWhatsApp = () => {
  const phone = '6282214094760' // Nomor WhatsApp toko

  let text = `Halo Admin, saya ingin memesan kue:%0A%0A`
  text += `*Nama Pemesan:* ${form.nama || 'Tanpa Nama'}%0A`
  text += `*Tanggal Ambil/Kirim:* ${form.tanggal || '-'}%0A%0A`
  
  if (cartItems.value.length > 0) {
    text += `*Rincian Pesanan:*%0A`
    cartItems.value.forEach((item, index) => {
      const qty = item.quantity || item.qty || 1
      text += `${index + 1}. *${item.name || item.nama}*%0A`
      text += `   - Ukuran: ${item.size || 'Standar'}%0A`
      text += `   - Jumlah: ${qty} pcs%0A`
      text += `   - Tulisan: ${item.note || item.catatan || '-' }%0A`
    })
  } else {
    text += `*Rincian Pesanan:* (Keranjang Kosong)%0A`
  }

  text += `%0AMohon info total pembayaran dan ketersediaannya ya. Terima kasih!`

  window.open(`https://wa.me/${phone}?text=${text}`, '_blank')
}
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white rounded-2xl shadow-lg border border-amber-100 my-10">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-800">Konfirmasi Pesanan WhatsApp</h2>
      <Link href="/katalog" class="text-sm font-semibold text-amber-700 hover:underline">
        ← Kembali ke Katalog
      </Link>
    </div>

    <!-- Form Data Pemesan -->
    <div class="space-y-4 mb-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemesan</label>
        <input v-model="form.nama" type="text" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm p-2.5 border focus:ring-amber-500" placeholder="Contoh: Rina Susanti" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengambilan / Pengiriman</label>
        <input v-model="form.tanggal" type="date" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm p-2.5 border focus:ring-amber-500" />
      </div>
    </div>

    <!-- Ringkasan Item Kue dari Keranjang Asli -->
    <div class="border-t border-b border-gray-200 py-4 mb-6">
      <div class="flex justify-between items-center mb-3">
        <h3 class="font-semibold text-lg text-gray-800">Detail Kue</h3>
        <Link href="/keranjang" class="text-xs font-semibold text-amber-700 hover:underline">
          Edit Keranjang 🛒
        </Link>
      </div>

      <div v-if="cartItems.length === 0" class="text-center py-6 bg-gray-50 rounded-xl">
        <p class="text-gray-400 text-sm mb-3">Keranjang belanja Anda masih kosong.</p>
        <Link href="/katalog" class="inline-block px-4 py-2 bg-amber-600 text-white rounded-lg text-xs font-semibold hover:bg-amber-700 transition">
          Pilih Kue dari Katalog 🍰
        </Link>
      </div>

      <div v-for="(item, index) in cartItems" :key="index" class="mb-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
        <p class="font-medium text-gray-800">{{ item.name || item.nama }}</p>
        <p class="text-sm text-gray-600">Ukuran: {{ item.size || 'Standar' }} | Qty: {{ item.quantity || item.qty || 1 }} pcs</p>
        <p class="text-sm text-gray-500 italic">Tulisan di Kue: {{ item.note || item.catatan || '-' }}</p>
      </div>
    </div>

    <!-- Tombol Kirim ke WhatsApp -->
    <button 
      @click="sendToWhatsApp" 
      class="w-full bg-green-600 text-white font-semibold py-3 px-4 rounded-xl hover:bg-green-700 transition flex items-center justify-center space-x-2 shadow-md">
      <span>Kirim Pesanan via WhatsApp 📱</span>
    </button>
  </div>
</template>s