<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    products: {
        type: Array,
        default: () => []
    }
});

// Format angka ke Rupiah
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(angka);
};
</script>

<template>
    <Head title="Beranda - Sweet Delights Artisan Bakery" />

    <div class="min-h-screen bg-[#FFFDF9] text-stone-800 font-sans">
        <!-- NAVBAR -->
        <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-amber-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">🍰</span>
                        <div>
                            <h1 class="font-serif text-2xl font-bold text-amber-900 leading-none">Sweet Delights</h1>
                            <p class="text-xs text-amber-600 tracking-widest uppercase">Artisan Bakery</p>
                        </div>
                    </div>

                    <div class="hidden md:flex space-x-8 font-medium text-stone-600">
                        <a href="#beranda" class="hover:text-amber-700 transition">Beranda</a>
                        <a href="#katalog" class="hover:text-amber-700 transition">Menu Kue</a>
                        <a href="#profil" class="hover:text-amber-700 transition">Profil Toko</a>
                        <a href="#kontak" class="hover:text-amber-700 transition">Kontak</a>
                    </div>

                    <div v-if="canLogin" class="flex items-center gap-3">
                        <Link
                            v-if="$page.props.auth?.user"
                            :href="route('dashboard')"
                            class="px-5 py-2.5 rounded-full bg-amber-800 text-white text-sm font-semibold hover:bg-amber-900 transition shadow"
                        >
                            Dashboard Admin
                        </Link>
                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="px-4 py-2 text-sm font-semibold text-amber-900 hover:text-amber-700 transition"
                            >
                                Masuk
                            </Link>
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="px-5 py-2.5 rounded-full bg-amber-700 text-white text-sm font-semibold hover:bg-amber-800 transition shadow-md"
                            >
                                Daftar
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <!-- HERO SECTION -->
        <section id="beranda" class="relative py-20 lg:py-28 overflow-hidden bg-gradient-to-br from-amber-50 via-orange-50/50 to-rose-50/40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold tracking-wider uppercase">
                        ✨ Dipanggang Segar Setiap Pagi
                    </span>
                    <h2 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold text-stone-900 leading-tight">
                        Maniskan Setiap Momen Spesial Bersama Kami
                    </h2>
                    <p class="text-lg text-stone-600 leading-relaxed">
                        Kami menghadirkan kue ulang tahun custom, pastry renyah, dan kue kering premium buatan tangan tanpa bahan pengawet.
                    </p>
                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="#katalog" class="px-8 py-4 rounded-full bg-amber-800 text-white font-semibold hover:bg-amber-900 transition shadow-lg">
                            Lihat Katalog Kue
                        </a>
                    </div>
                </div>
                <div class="relative">
                    <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl border-8 border-white">
                        <img src="https://images.unsplash.com/photo-1588195538326-c5b1e9f80a1b?auto=format&fit=crop&w=900&q=80" alt="Kue Spesial" class="w-full h-full object-cover"/>
                    </div>
                </div>
            </div>
        </section>

        <!-- KATALOG & MENU KUE (DARI DATABASE) -->
        <section id="katalog" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h3 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mb-4">Menu Favorit & Katalog Kue</h3>
                <p class="text-stone-600">Pilihan kue terbaik kami yang siap menemani acara spesial Anda.</p>
            </div>

            <!-- JIKA PRODUK KOSONG -->
            <div v-if="products.length === 0" class="text-center py-12 text-stone-400 bg-white rounded-2xl border border-amber-100 shadow-sm">
                Belum ada menu kue di katalog. Silakan tambahkan melalui Dashboard Admin.
            </div>

            <!-- GRID PRODUK -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div v-for="product in products" :key="product.id" class="bg-white rounded-2xl overflow-hidden shadow-md border border-stone-100 flex flex-col justify-between hover:shadow-lg transition">
                    <div>
                        <div class="h-56 overflow-hidden relative">
                            <img 
                                :src="product.image || 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80'" 
                                :alt="product.name" 
                                class="w-full h-full object-cover" 
                            />
                            <span class="absolute top-3 left-3 bg-white/90 px-3 py-1 rounded-full text-xs font-semibold text-amber-900 shadow">
                                {{ product.category }}
                            </span>
                        </div>
                        <div class="p-6">
                            <h4 class="font-serif text-xl font-bold text-stone-900 mb-2">{{ product.name }}</h4>
                            <p class="text-sm text-stone-500 line-clamp-2 mb-4">{{ product.description }}</p>
                        </div>
                    </div>

                    <div class="p-6 pt-0 border-t border-stone-100 mt-4 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-stone-400 block">Harga</span>
                            <span class="font-bold text-lg text-amber-800">{{ formatRupiah(product.price) }}</span>
                        </div>
                        <Link 
                            :href="route('checkout')" 
                            class="px-4 py-2 rounded-xl bg-amber-800 text-white text-xs font-semibold hover:bg-amber-900 transition flex items-center gap-1.5 shadow"
                        >
                            🛒 Pesan / Keranjang
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- PROFIL TOKO & ALAMAT -->
        <section id="profil" class="py-20 bg-amber-50/50 border-t border-amber-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-4">
                    <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-bold uppercase tracking-wider">
                        Tentang Kami
                    </span>
                    <h3 class="font-serif text-3xl font-bold text-stone-900">Sweet Delights Artisan Bakery</h3>
                    <p class="text-stone-600 leading-relaxed text-sm">
                        Kami adalah toko kue artisan yang mendedikasikan diri untuk menyajikan produk pastry, kue ulang tahun, dan kue kering berkualitas tinggi dengan bahan-bahan pilihan terbaik tanpa pengawet. Setiap produk dipanggang setiap hari demi menjaga kesegaran dan rasa otentiknya.
                    </p>
                    <div class="pt-2 space-y-2 text-sm text-stone-700">
                        <p>📍 <strong>Alamat Toko:</strong> Jl. Pattimura No. 12, Kota Banda Aceh</p>
                        <p>🕒 <strong>Jam Operasional:</strong> Senin - Minggu (08.00 - 20.00 WIB)</p>
                    </div>
                </div>
                <div class="rounded-3xl overflow-hidden shadow-lg border-4 border-white">
                    <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=80" alt="Suasana Toko" class="w-full h-72 object-cover" />
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer id="kontak" class="bg-stone-900 text-stone-300 py-12 border-t border-stone-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-6">
                <div>
                    <h3 class="font-serif text-xl font-bold text-white">Sweet Delights Artisan Bakery</h3>
                    <p class="text-xs text-stone-400 mt-1">Maniskan harimu dengan kelezatan autentik.</p>
                </div>
                <p class="text-xs text-stone-500">&copy; 2026 Sweet Delights. Hak cipta dilindungi.</p>
            </div>
        </footer>
    </div>
</template>