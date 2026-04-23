<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import MainLayout from '../../Layouts/MainLayout.vue';
import { useProductApi } from '../../composables/useProductApi';

const { fetchProducts, fetchCategories, loading, error } = useProductApi();

const items = ref([]);
const meta = ref(null);
const links = ref(null);
const categories = ref([]);
const categoryId = ref('');
const searchInput = ref('');
const searchDebounced = ref('');
const page = ref(1);

let debounceTimer;

watch(searchInput, (value) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        searchDebounced.value = value;
    }, 400);
});

watch([categoryId, searchDebounced], () => {
    page.value = 1;
    load();
});

watch(page, () => {
    load();
});

const excerpt = (text, len = 140) => {
    if (!text) {
        return '';
    }

    return text.length > len ? `${text.slice(0, len).trim()}…` : text;
};

async function load() {
    try {
        const params = { page: page.value, per_page: 12 };
        if (categoryId.value) {
            params.category_id = categoryId.value;
        }
        if (searchDebounced.value.trim()) {
            params.search = searchDebounced.value.trim();
        }
        const data = await fetchProducts(params);
        items.value = data.data;
        meta.value = data.meta;
        links.value = data.links;
    } catch {
        items.value = [];
        meta.value = null;
        links.value = null;
    }
}

onMounted(async () => {
    try {
        categories.value = await fetchCategories();
    } catch {
        categories.value = [];
    }
    await load();
});

const currentPage = computed(() => meta.value?.current_page ?? 1);
const lastPage = computed(() => meta.value?.last_page ?? 1);
</script>

<template>
    <MainLayout>
        <div class="space-y-8">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Каталог товаров</h1>
                <p class="mt-1 text-slate-600">Публичный список с фильтром по категории и поиском.</p>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-slate-700">Категория</label>
                    <select
                        v-model="categoryId"
                        class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"
                    >
                        <option value="">Все категории</option>
                        <option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option>
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-slate-700">Поиск</label>
                    <input
                        v-model="searchInput"
                        type="search"
                        placeholder="Название или описание…"
                        class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"
                    />
                </div>
            </div>

            <p v-if="error" class="rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ error }}</p>
            <p v-else-if="loading" class="text-sm text-slate-500">Загрузка…</p>

            <ul v-else class="grid gap-4 sm:grid-cols-2">
                <li
                    v-for="p in items"
                    :key="p.id"
                    class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:shadow-md"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <Link
                                :href="`/product/${p.id}`"
                                class="text-lg font-semibold text-slate-900 group-hover:text-indigo-700"
                            >
                                {{ p.name }}
                            </Link>
                            <p class="mt-1 text-xs font-medium uppercase tracking-wide text-indigo-600">
                                {{ p.category?.name ?? '—' }}
                            </p>
                        </div>
                        <p class="shrink-0 text-lg font-bold text-slate-900">{{ Number(p.price).toLocaleString('ru-RU') }} ₽</p>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">{{ excerpt(p.description) }}</p>
                    <Link
                        :href="`/product/${p.id}`"
                        class="mt-4 inline-flex text-sm font-medium text-indigo-600 hover:text-indigo-800"
                    >
                        Подробнее →
                    </Link>
                </li>
            </ul>

            <div v-if="meta && lastPage > 1" class="flex items-center justify-between border-t border-slate-200 pt-6">
                <button
                    type="button"
                    :disabled="currentPage <= 1"
                    class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 disabled:cursor-not-allowed disabled:opacity-40 hover:bg-slate-50"
                    @click="page = currentPage - 1"
                >
                    Назад
                </button>
                <span class="text-sm text-slate-600">Страница {{ currentPage }} из {{ lastPage }}</span>
                <button
                    type="button"
                    :disabled="currentPage >= lastPage"
                    class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 disabled:cursor-not-allowed disabled:opacity-40 hover:bg-slate-50"
                    @click="page = currentPage + 1"
                >
                    Вперёд
                </button>
            </div>
        </div>
    </MainLayout>
</template>
