<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    product: Object
});

// Inisialisasi form dengan data produk yang sudah ada sebelumnya
const form = useForm({
    name: props.product.name,
    category: props.product.category,
    price: props.product.price,
    stock: props.product.stock,
    description: props.product.description,
    image: props.product.image,
});

const submit = () => {
    form.put(route('admin.products.update', props.product.id));
};
</script>

<template>
    <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow mt-10">
        <h1 class="text-2xl font-bold mb-6 text-amber-800">Edit Menu Kue</h1>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="block font-medium">Nama Kue</label>
                v-model="form.name" type="text" class="w-full border rounded p-2" required />
            </div>

            <div>
                <label class="block font-medium">Kategori</label>
                <input v-model="form.category" type="text" class="w-full border rounded p-2" required />
            </div>

            <div>
                <label class="block font-medium">Harga (Rp)</label>
                <input v-model="form.price" type="number" class="w-full border rounded p-2" required />
            </div>

            <div>
                <label class="block font-medium">Stok</label>
                <input v-model="form.stock" type="number" class="w-full border rounded p-2" />
            </div>

            <div>
                <label class="block font-medium">Link Gambar (URL)</label>
                <input v-model="form.image" type="text" class="w-full border rounded p-2" placeholder="Tempel link gambar di sini" />
            </div>

            <div>
                <label class="block font-medium">Deskripsi</label>
                <textarea v-model="form.description" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <a :href="route('admin.products.index')" class="px-4 py-2 bg-gray-300 rounded">Batal</a>
                <button type="submit" class="px-4 py-2 bg-amber-700 text-white rounded" :disabled="form.processing">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</template>