<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';

const cart = ref([]);

// 1. Ambil data keranjang dari localStorage saat halaman dibuka
onMounted(() => {
    loadCart();
});

const loadCart = () => {
    try {
        const saved = localStorage.getItem('cart');
        cart.value = saved ? JSON.parse(saved) : [];
    } catch (e) {
        cart.value = [];
    }
};

// 2. Simpan perubahan kembali ke localStorage
const saveCart = () => {
    localStorage.setItem('cart', JSON.stringify(cart.value));
};

// 3. Tambah / Kurangi jumlah kue
const updateQty = (index, change) => {
    const newQty = (cart.value[index].quantity || 1) + change;
    if (newQty > 0) {
        cart.value[index].quantity = newQty;
        saveCart();
    }
};

// 4. Hapus kue dari keranjang
const removeItem = (index) => {
    cart.value.splice(index, 1);
    saveCart();
};

// 5. Hitung total harga otomatis
const totalPrice = computed(() => {
    return cart.value.reduce((sum, item) => {
        const qty = item.quantity || item.qty || 1;
        return sum + (item.price * qty);
    }, 0);
});
</script>

<template>
    <Head title="Keranjang Belanja - Sweet Delights" />

    <div class="min-h-screen bg-[#FFFDF9] text-stone-800 font-sans p-6">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8 pb-4 border-b border-amber-100">
                <h1 class="font-serif text-3xl font-bold text-stone-900">🛒 Keranjang Belanja</h1>
                <Link href="/katalog" class="text-sm font-semibold text-amber-800 hover:underline">
                    ← Kembali ke Katalog
                </Link>
            </div>

            <!-- Jika Keranjang Kosong -->
            <div v-if="cart.length === 0" class="bg-white p-10 rounded-2xl shadow-sm border border-amber-100 text-center">
                <p class="text-stone-500 mb-6">Keranjang belanja Anda masih kosong.</p>
                <Link href="/katalog" class="px-6 py-3 bg-amber-800 text-white rounded-xl font-semibold hover:bg-amber-900 transition">
                    Pilih Kue Sekarang 🍰
                </Link>
            </div>

            <!-- Daftar Item di Keranjang -->
            <div v-else class="space-y-4">
                <div v-for="(item, index) in cart" :key="index" class="bg-white p-4 rounded-2xl shadow-sm border border-amber-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-4">
                        <img v-if="item.image" :src="item.image" class="w-20 h-20 object-cover rounded-xl" />
                        <div>
                            <h3 class="font-bold text-lg text-stone-900">{{ item.name }}</h3>
                            <p class="text-xs text-stone-600">Ukuran: {{ item.size || 'Standar' }}</p>
                            <p class="text-xs text-stone-500 italic">Catatan: {{ item.note || '-' }}</p>
                            <p class="text-amber-800 font-semibold mt-1">
                                Rp {{ (item.price * (item.quantity || item.qty || 1)).toLocaleString('id-ID') }}
                            </p>
                        </div>
                    </div>

                    <!-- Kontrol Jumlah & Hapus -->
                    <div class="flex items-center gap-3 self-end sm:self-center">
                        <div class="flex items-center border border-stone-300 rounded-lg overflow-hidden">
                            <button @click="updateQty(index, -1)" class="px-3 py-1 bg-stone-100 hover:bg-stone-200 font-bold">-</button>
                            <span class="px-3 py-1 text-sm font-semibold">{{ item.quantity || item.qty || 1 }}</span>
                            <button @click="updateQty(index, 1)" class="px-3 py-1 bg-stone-100 hover:bg-stone-200 font-bold">+</button>
                        </div>
                        <button @click="removeItem(index)" class="text-red-500 hover:text-red-700 text-sm font-semibold px-2">
                            Hapus
                        </button>
                    </div>
                </div>

                <!-- Ringkasan Total & Tombol Checkout -->
                <div class="bg-white p-6 rounded-2xl shadow-md border border-amber-200 mt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div>
                        <p class="text-sm text-stone-500">Total Estimasi Pembayaran:</p>
                        <p class="text-2xl font-bold text-amber-900">Rp {{ totalPrice.toLocaleString('id-ID') }}</p>
                    </div>
                    <Link href="/checkout" class="w-full sm:w-auto text-center px-8 py-3.5 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition shadow-md">
                        Lanjut ke Checkout WhatsApp →
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>