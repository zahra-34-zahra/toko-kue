<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, reactive, onMounted } from 'vue';

// Menerima data produk langsung dari Database (via routes/web.php)
const props = defineProps({
    products: {
        type: Array,
        default: () => []
    }
});

// Menyimpan pilihan ukuran & catatan untuk setiap produk berdasarkan ID-nya
const itemOptions = reactive({});
const cartCount = ref(0);

// Inisialisasi opsi default untuk setiap produk dari database & hitung isi keranjang
onMounted(() => {
    props.products.forEach(product => {
        itemOptions[product.id] = {
            size: '20 cm (Standar)',
            note: ''
        };
    });
    updateCartCount();
});

const updateCartCount = () => {
    try {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        cartCount.value = cart.reduce((total, item) => total + (item.quantity || 1), 0);
    } catch (e) {
        cartCount.value = 0;
    }
};

// Format path gambar (mendukung URL penuh maupun file upload dari folder storage Laravel)
const getImageUrl = (image) => {
    if (!image) {
        return 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=400&q=80';
    }
    if (image.startsWith('http://') || image.startsWith('https://') || image.startsWith('/')) {
        return image;
    }
    return `/storage/${image}`;
};

// Fungsi saat tombol "Tambah ke Keranjang" diklik
const addToCart = (product) => {
    let cart = [];
    try {
        cart = JSON.parse(localStorage.getItem('cart') || '[]');
    } catch (e) {
        cart = [];
    }

    const selectedSize = itemOptions[product.id]?.size || '20 cm (Standar)';
    const rawNote = itemOptions[product.id]?.note || '';
    const customNote = rawNote.trim() !== '' ? rawNote.trim() : '-';

    // Cek apakah produk dengan ID dan ukuran yang sama sudah ada di keranjang
    const existingIndex = cart.findIndex(
        item => item.id === product.id && item.size === selectedSize
    );

    if (existingIndex > -1) {
        cart[existingIndex].quantity += 1;
        if (customNote !== '-') {
            cart[existingIndex].note = customNote;
        }
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: Number(product.price),
            quantity: 1,
            size: selectedSize,
            note: customNote,
            image: getImageUrl(product.image)
        });
    }

    // Simpan kembali ke localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();

    // Reset catatan setelah masuk keranjang
    if (itemOptions[product.id]) {
        itemOptions[product.id].note = '';
    }

    alert(`"${product.name}" berhasil ditambahkan ke keranjang!`);
};
</script>

<template>
    <Head title="Katalog Kue - Sweet Delights" />

    <div class="min-h-screen bg-[#FFFDF9] text-stone-800 font-sans p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Header & Navigasi -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 pb-4 border-b border-amber-100">
                <div>
                    <Link href="/" class="text-xs font-semibold text-amber-800 hover:underline">
                        ← Kembali ke Beranda
                    </Link>
                    <h1 class="font-serif text-3xl font-bold text-stone-900 mt-1">Katalog Kue Sweet Delights</h1>
                </div>

                <Link 
                    href="/keranjang" 
                    class="px-5 py-2.5 bg-amber-800 text-white rounded-xl font-semibold hover:bg-amber-900 transition flex items-center gap-2 shadow-sm"
                >
                    <span>🛒 Lihat Keranjang</span>
                    <span v-if="cartCount > 0" class="bg-white text-amber-900 text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ cartCount }}
                    </span>
                </Link>
            </div>

            <!-- Tampilan jika Database belum memiliki data produk -->
            <div v-if="products.length === 0" class="bg-white p-12 rounded-2xl shadow-sm border border-amber-100 text-center">
                <p class="text-stone-500 mb-4">Belum ada menu kue yang tersedia di katalog saat ini.</p>
                <Link href="/admin/products" class="inline-block px-5 py-2.5 bg-amber-800 text-white rounded-xl text-sm font-semibold hover:bg-amber-900 transition">
                    Kelola Produk di Admin Dashboard
                </Link>
            </div>

            <!-- Grid Produk dari Database -->
            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div 
                    v-for="product in products" 
                    :key="product.id" 
                    class="bg-white p-5 rounded-2xl shadow-md border border-amber-100 flex flex-col justify-between"
                >
                    <div>
                        <div class="relative mb-4">
                            <img 
                                :src="getImageUrl(product.image)" 
                                :alt="product.name"
                                class="w-full h-48 object-cover rounded-xl" 
                            />
                            <span 
                                v-if="product.category" 
                                class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-amber-900 text-xs font-semibold px-3 py-1 rounded-full shadow-sm"
                            >
                                {{ product.category }}
                            </span>
                        </div>

                        <h3 class="font-bold text-lg text-stone-900">{{ product.name }}</h3>
                        <p class="text-amber-800 font-bold text-base mt-1">
                            Rp {{ Number(product.price).toLocaleString('id-ID') }}
                        </p>
                        <p v-if="product.description" class="text-xs text-stone-500 mt-2 line-clamp-2">
                            {{ product.description }}
                        </p>
                        <p class="text-xs text-stone-400 mt-1 mb-4">
                            Stok: {{ product.stock ?? 'Tersedia' }}
                        </p>

                        <!-- Pilihan Ukuran Kue -->
                        <div v-if="itemOptions[product.id]" class="mb-3">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Pilih Ukuran:</label>
                            <select 
                                v-model="itemOptions[product.id].size" 
                                class="w-full border border-stone-300 rounded-lg p-2 text-sm bg-stone-50 focus:ring-amber-500 focus:border-amber-500"
                            >
                                <option value="15 cm (Kecil)">15 cm (Kecil)</option>
                                <option value="20 cm (Standar)">20 cm (Standar)</option>
                                <option value="25 cm (Besar)">25 cm (Besar)</option>
                            </select>
                        </div>

                        <!-- Input Tulisan / Catatan di Atas Kue -->
                        <div v-if="itemOptions[product.id]" class="mb-5">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Tulisan di Atas Kue:</label>
                            <input 
                                type="text" 
                                v-model="itemOptions[product.id].note" 
                                placeholder="Contoh: Happy Birthday Rina" 
                                class="w-full border border-stone-300 rounded-lg p-2 text-sm bg-stone-50 focus:ring-amber-500 focus:border-amber-500"
                            />
                        </div>
                    </div>

                    <!-- Tombol Tambah ke Keranjang -->
                    <button 
                        @click="addToCart(product)" 
                        :disabled="product.stock !== null && product.stock <= 0"
                        class="w-full bg-amber-800 text-white py-2.5 rounded-xl font-semibold hover:bg-amber-900 transition disabled:bg-stone-300 disabled:cursor-not-allowed"
                    >
                        {{ product.stock !== null && product.stock <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang 🛒' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>