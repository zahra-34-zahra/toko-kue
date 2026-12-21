<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Login Admin - Sweet Delights" />

    <div class="min-h-screen bg-[#FFFDF9] flex flex-col justify-center items-center p-6 font-sans text-stone-800">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-lg border border-amber-100 p-8">
            <!-- Header Toko -->
            <div class="text-center mb-8">
                <Link href="/" class="inline-block">
                    <h1 class="font-serif text-3xl font-bold text-amber-900">Sweet Delights</h1>
                    <p class="text-xs tracking-widest uppercase text-stone-400 mt-1">Admin Portal</p>
                </Link>
            </div>

            <div v-if="status" class="mb-4 font-medium text-sm text-emerald-600 bg-emerald-50 p-3 rounded-xl">
                {{ status }}
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1">Email Admin</label>
                    <input
                        type="email"
                        v-model="form.email"
                        required
                        autofocus
                        placeholder="admin@sweetdelights.com"
                        class="w-full border border-stone-300 rounded-xl p-3 text-sm focus:ring-amber-500 focus:border-amber-500 bg-stone-50"
                    />
                    <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1">Password</label>
                    <input
                        type="password"
                        v-model="form.password"
                        required
                        placeholder="••••••••"
                        class="w-full border border-stone-300 rounded-xl p-3 text-sm focus:ring-amber-500 focus:border-amber-500 bg-stone-50"
                    />
                    <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" v-model="form.remember" class="rounded border-stone-300 text-amber-800 shadow-sm focus:ring-amber-500" />
                        <span class="ml-2 text-xs text-stone-600">Ingat saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full py-3 bg-amber-800 text-white rounded-xl font-bold shadow-md hover:bg-amber-900 transition disabled:opacity-50"
                >
                    {{ form.processing ? 'Memproses...' : 'Masuk ke Dashboard' }}
                </button>
            </form>

            <div class="mt-6 text-center">
                <Link href="/" class="text-xs text-stone-500 hover:text-amber-800 hover:underline">
                    &larr; Kembali ke Beranda Toko
                </Link>
            </div>
        </div>
    </div>
</template>