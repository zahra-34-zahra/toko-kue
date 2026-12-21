<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    products: {
        type: Array,
        default: () => []
    }
});

const showAddModal = ref(false);
const showEditModal = ref(false);
const selectedProduct = ref(null);

const form = useForm({
    name: '',
    category: 'Kue Ulang Tahun',
    price: '',
    stock: 10,
    description: '',
    image: ''
});

const editForm = useForm({
    name: '',
    category: '',
    price: '',
    stock: 10,
    description: '',
    image: ''
});

// Aksi Tambah Produk
const submitProduct = () => {
    form.post(route('admin.products.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            showAddModal.value = false;
        },
    });
};

// Buka Modal Edit dan Masukkan Data Awal
const openEditModal = (product) => {
    selectedProduct.value = product;
    editForm.name = product.name;
    editForm.category = product.category;
    editForm.price = product.price;
    editForm.stock = product.stock;
    editForm.description = product.description;
    editForm.image = product.image;
    showEditModal.value = true;
};

// Aksi Update Produk
const updateProduct = () => {
    editForm.put(route('admin.products.update', selectedProduct.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            showEditModal.value = false;
            editForm.reset();
        }
    });
};

// Aksi Hapus Produk
const deleteProduct = (id) => {
    if (confirm('Yakin ingin menghapus menu ini?')) {
        router.delete(route('admin.products.destroy', id), {
            preserveScroll: true
        });
    }
};

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(angka);
};
</script>

<template>
    <Head title="Dashboard Admin - Sweet Delights" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-stone-800">Dashboard Admin Sweet Delights 🍰</h2>
        </template>

        <div class="py-12 bg-[#FFFDF9] min-h-screen">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                
                <!-- Notifikasi Sukses -->
                <div v-if="$page.props.flash?.success" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-medium">
                    ✅ {{ $page.props.flash.success }}
                </div>

                <!-- Tombol & Tabel Katalog -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-amber-100 p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-serif text-lg font-bold text-stone-800">Kelola Katalog Produk</h3>
                        <button @click="showAddModal = true" class="px-5 py-2.5 bg-amber-800 text-white rounded-xl text-xs font-semibold hover:bg-amber-900 transition shadow">
                            + Tambah Produk Baru
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-amber-50/50 text-stone-600 text-xs uppercase tracking-wider">
                                    <th class="py-3 px-6">Nama Produk</th>
                                    <th class="py-3 px-6">Kategori</th>
                                    <th class="py-3 px-6">Harga</th>
                                    <th class="py-3 px-6">Stok</th>
                                    <th class="py-3 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
                                <tr v-if="products.length === 0">
                                    <td colspan="5" class="py-8 text-center text-stone-400">Belum ada produk. Silakan tambah produk baru.</td>
                                </tr>
                                <tr v-for="product in products" :key="product.id" class="hover:bg-stone-50/50">
                                    <td class="py-4 px-6 font-medium text-stone-900 flex items-center gap-3">
                                        <img :src="product.image || 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=100&q=80'" class="w-10 h-10 rounded-lg object-cover border" />
                                        <div>
                                            <p class="font-bold">{{ product.name }}</p>
                                            <p class="text-xs text-stone-400 truncate max-w-xs">{{ product.description }}</p>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6"><span class="px-2.5 py-1 bg-amber-50 text-amber-800 rounded-md text-xs font-semibold">{{ product.category }}</span></td>
                                    <td class="py-4 px-6 font-semibold text-amber-900">{{ formatRupiah(product.price) }}</td>
                                    <td class="py-4 px-6">{{ product.stock }} pcs</td>
                                    <td class="py-4 px-6 text-center space-x-2">
                                        <!-- Tombol Edit -->
                                        <button @click="openEditModal(product)" class="text-sky-600 hover:text-sky-800 text-xs font-semibold px-3 py-1.5 bg-sky-50 rounded-lg transition">Edit</button>
                                        <!-- Tombol Hapus -->
                                        <button @click="deleteProduct(product.id)" class="text-rose-600 hover:text-rose-800 text-xs font-semibold px-3 py-1.5 bg-rose-50 rounded-lg transition">Hapus</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah Produk -->
        <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-amber-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-serif text-xl font-bold text-stone-900">🍰 Tambah Menu Kue Baru</h3>
                    <button @click="showAddModal = false" class="text-stone-400 hover:text-stone-600 text-xl font-bold">&times;</button>
                </div>

                <form @submit.prevent="submitProduct" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Kue *</label>
                        <input v-model="form.name" type="text" required placeholder="Contoh: Red Velvet Cake" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500" />
                        <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Kategori *</label>
                            <select v-model="form.category" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500">
                                <option>Kue Ulang Tahun</option>
                                <option>Tart & Buah</option>
                                <option>Kue Kering</option>
                                <option>Pastry</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Stok (Pcs)</label>
                            <input v-model="form.stock" type="number" min="0" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Harga (Rp) *</label>
                        <input v-model="form.price" type="number" required min="0" placeholder="250000" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Link Gambar (URL)</label>
                        <input v-model="form.image" type="text" placeholder="https://..." class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Deskripsi</label>
                        <textarea v-model="form.description" rows="2" placeholder="Deskripsi rasa..." class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500"></textarea>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="showAddModal = false" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-stone-600 hover:bg-stone-100">Batal</button>
                        <button type="submit" :disabled="form.processing" class="px-6 py-2.5 bg-amber-800 text-white rounded-xl text-xs font-semibold hover:bg-amber-900 shadow disabled:opacity-50">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan ke Katalog' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Produk -->
        <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-amber-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-serif text-xl font-bold text-stone-900">✏️ Edit Menu Kue</h3>
                    <button @click="showEditModal = false" class="text-stone-400 hover:text-stone-600 text-xl font-bold">&times;</button>
                </div>

                <form @submit.prevent="updateProduct" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Kue *</label>
                        <input v-model="editForm.name" type="text" required class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Kategori *</label>
                            <select v-model="editForm.category" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500">
                                <option>Kue Ulang Tahun</option>
                                <option>Tart & Buah</option>
                                <option>Kue Kering</option>
                                <option>Pastry</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Stok (Pcs)</label>
                            <input v-model="editForm.stock" type="number" min="0" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Harga (Rp) *</label>
                        <input v-model="editForm.price" type="number" required min="0" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Link Gambar (URL)</label>
                        <input v-model="editForm.image" type="text" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Deskripsi</label>
                        <textarea v-model="editForm.description" rows="2" class="w-full rounded-xl border-stone-300 text-sm focus:ring-amber-500"></textarea>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="showEditModal = false" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-stone-600 hover:bg-stone-100">Batal</button>
                        <button type="submit" :disabled="editForm.processing" class="px-6 py-2.5 bg-amber-800 text-white rounded-xl text-xs font-semibold hover:bg-amber-900 shadow disabled:opacity-50">
                            {{ editForm.processing ? 'Memperbarui...' : 'Simpan Perubahan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>