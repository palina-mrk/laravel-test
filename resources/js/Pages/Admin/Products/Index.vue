<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import MainLayout from '../../../Layouts/MainLayout.vue';
import ConfirmModal from '../../../Components/ConfirmModal.vue';
import { useAuth } from '../../../composables/useAuth';
import { useProductApi } from '../../../composables/useProductApi';

const { isAuthenticated, logout } = useAuth();
const { fetchProducts, deleteProduct, loading, error } = useProductApi();

const items = ref([]);
const meta = ref(null);
const page = ref(1);
const modalOpen = ref(false);
const pendingId = ref(null);
const localError = ref('');

const currentPage = computed(() => meta.value?.current_page ?? 1);
const lastPage = computed(() => meta.value?.last_page ?? 1);

async function load() {
    localError.value = '';
    try {
        const data = await fetchProducts({ page: page.value, per_page: 12 });
        items.value = data.data;
        meta.value = data.meta;
    } catch (e) {
        if (e.response?.status === 401) {
            localStorage.removeItem('catalog_auth_token');
            router.visit('/login');
        }
    }
}

watch(page, () => {
    load();
});

onMounted(() => {
    if (!isAuthenticated.value) {
        router.visit('/login');

        return;
    }
    load();
});

function askDelete(id) {
    pendingId.value = id;
    modalOpen.value = true;
}

async function confirmDelete() {
    if (pendingId.value == null) {
        return;
    }
    try {
        await deleteProduct(pendingId.value);
        modalOpen.value = false;
        pendingId.value = null;
        await load();
    } catch (e) {
        localError.value = e.response?.data?.message ?? 'Не удалось удалить.';
        modalOpen.value = false;
    }
}

function cancelDelete() {
    modalOpen.value = false;
    pendingId.value = null;
}

async function onLogout() {
    await logout();
    router.visit('/');
}
</script>

<template>
    <MainLayout>
        <div class="space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Управление товарами</h1>
                    <p class="text-sm text-slate-600">Создание, редактирование и удаление позиций каталога.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <Link
                        href="/admin/products/create"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                    >
                        Добавить товар
                    </Link>
                    <button
                        type="button"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                        @click="onLogout"
                    >
                        Выход
                    </button>
                </div>
            </div>

            <p v-if="error || localError" class="rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ localError || error }}
            </p>
            <p v-else-if="loading" class="text-sm text-slate-500">Загрузка…</p>

            <div v-else class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Название</th>
                            <th class="px-4 py-3">Категория</th>
                            <th class="px-4 py-3">Цена</th>
                            <th class="px-4 py-3 text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="p in items" :key="p.id" class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ p.name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ p.category?.name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-900">{{ Number(p.price).toLocaleString('ru-RU') }} ₽</td>
                            <td class="px-4 py-3 text-right">
                                <Link
                                    :href="`/admin/products/${p.id}/edit`"
                                    class="mr-2 font-medium text-indigo-600 hover:text-indigo-800"
                                >
                                    Изменить
                                </Link>
                                <button type="button" class="font-medium text-rose-600 hover:text-rose-800" @click="askDelete(p.id)">
                                    Удалить
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="meta && lastPage > 1" class="flex items-center justify-between">
                <button
                    type="button"
                    :disabled="currentPage <= 1"
                    class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 disabled:opacity-40"
                    @click="page = currentPage - 1"
                >
                    Назад
                </button>
                <span class="text-sm text-slate-600">{{ currentPage }} / {{ lastPage }}</span>
                <button
                    type="button"
                    :disabled="currentPage >= lastPage"
                    class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 disabled:opacity-40"
                    @click="page = currentPage + 1"
                >
                    Вперёд
                </button>
            </div>
        </div>

        <ConfirmModal
            :show="modalOpen"
            title="Удалить товар?"
            message="Это действие помечает товар как удалённый (soft delete). Продолжить?"
            @confirm="confirmDelete"
            @cancel="cancelDelete"
        />
    </MainLayout>
</template>
