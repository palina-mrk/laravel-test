<script setup>
import { Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import MainLayout from '../../Layouts/MainLayout.vue';
import { useProductApi } from '../../composables/useProductApi';

const props = defineProps({
    id: { type: Number, required: true },
});

const { fetchProduct, loading, error } = useProductApi();
const product = ref(null);

onMounted(async () => {
    try {
        product.value = await fetchProduct(props.id);
    } catch {
        product.value = null;
    }
});
</script>

<template>
    <MainLayout>
        <div class="space-y-6">
            <Link href="/" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">← К списку</Link>

            <p v-if="loading" class="text-slate-500">Загрузка…</p>
            <div v-else-if="error" class="rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ error }}</div>
            <article v-else-if="product" class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">{{ product.category?.name }}</p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900">{{ product.name }}</h1>
                <p class="mt-4 text-2xl font-bold text-slate-900">{{ Number(product.price).toLocaleString('ru-RU') }} ₽</p>
                <p class="mt-6 whitespace-pre-line text-slate-700 leading-relaxed">{{ product.description || 'Описание отсутствует.' }}</p>
            </article>
        </div>
    </MainLayout>
</template>
