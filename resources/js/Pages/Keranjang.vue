<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

// Contoh data item di dalam keranjang
const cartItems = ref([
    { id: 1, name: 'Belgian Chocolate Truffle', price: 285000, quantity: 1, image: 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=200&q=80' }
]);

const updateQty = (item, amount) => {
    item.quantity += amount;
    if (item.quantity < 1) item.quantity = 1;
};

// Fungsi untuk merangkum data keranjang dan membuka WhatsApp
const checkoutWhatsApp = () => {
    const phone = '6282214094760'; // Nomor WhatsApp toko
    let message = 'Halo Sweet Delights, saya ingin memesan kue berikut dari keranjang:%0A%0A';

    cartItems.value.forEach((item, index) => {
        const subtotal = item.price * item.quantity;
        message += `${index + 1}. *${item.name}*%0A`;
        message += `   - Jumlah: ${item.quantity}%0A`;
        message += `   - Harga: Rp ${subtotal.toLocaleString('id-ID')}%0A%0A`;
    });

    const total = cartItems.value.reduce((acc, item) => acc + (item.price * item.quantity), 0);
    message += `*Total Pembayaran: Rp ${total.toLocaleString('id-ID')}*%0A%0AMohon konfirmasinya ya. Terima kasih!`;

    // Membuka link WhatsApp di tab baru
    window.open(`https://wa.me/${phone}?text=${message}`, '_blank');
};
</script>

<template>
    <Head title="Keranjang Belanja - Sweet Delights" />

    <div class="min-h-screen bg-[#FFFDF9] text-stone-800 font-sans p-6">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8 pb-4 border-b border-amber-100">
                <Link href="/katalog" class="text-amber-800 font-semibold text-sm hover:underline">
                    &larr; Lanjut Belanja
                </Link>
                <h1 class="font-serif text-2xl font-bold text-stone-900">Keranjang Belanja Kamu</h1>
                <div></div>
            </div>

            <div class="bg-white rounded-2xl shadow-md p-6 border border-amber-100">
                <div v-if="cartItems.length === 0" class="text-center py-12">
                    <p class="text-stone-500 mb-4">Keranjang belanjaanmu masih kosong.</p>
                    <Link href="/katalog" class="px-6 py-3 bg-amber-800 text-white rounded-full font-semibold">
                        Lihat Menu Kue
                    </Link>
                </div>

                <div v-else>
                    <div v-for="item in cartItems" :key="item.id" class="flex items-center justify-between py-4 border-b border-stone-100">
                        <div class="flex items-center gap-4">
                            <img :src="item.image" class="w-16 h-16 rounded-xl object-cover" />
                            <div>
                                <h3 class="font-bold text-stone-900">{{ item.name }}</h3>
                                <p class="text-sm text-amber-800 font-semibold">Rp {{ item.price.toLocaleString('id-ID') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button @click="updateQty(item, -1)" class="w-8 h-8 rounded-lg bg-stone-100 font-bold hover:bg-stone-200 transition">-</button>
                            <span class="font-semibold">{{ item.quantity }}</span>
                            <button @click="updateQty(item, 1)" class="w-8 h-8 rounded-lg bg-stone-100 font-bold hover:bg-stone-200 transition">+</button>
                        </div>
                    </div>

                    <!-- Total & Tombol Checkout WhatsApp -->
                    <div class="mt-8 pt-4 border-t border-stone-200 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div>
                            <p class="text-sm text-stone-500">Total Pembayaran:</p>
                            <p class="text-2xl font-bold text-amber-900">
                                Rp {{ cartItems.reduce((acc, item) => acc + (item.price * item.quantity), 0).toLocaleString('id-ID') }}
                            </p>
                        </div>
                        <button 
                            @click="checkoutWhatsApp" 
                            class="w-full sm:w-auto px-8 py-3.5 bg-emerald-600 text-white rounded-xl font-bold shadow-lg hover:bg-emerald-700 transition flex items-center justify-center gap-2"
                        >
                            <span>Checkout via WhatsApp</span> 📱
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>