<script setup>
import { Link, router } from '@inertiajs/vue3';
import { onMounted, reactive, ref, computed } from 'vue';
import MainLayout from '../../../Layouts/MainLayout.vue';
import { useAuth } from '../../../composables/useAuth';
import { useProductApi } from '../../../composables/useProductApi';

const props = defineProps({
    productId: { type: Number, default: null },
});

const { isAuthenticated } = useAuth();
const { fetchCategories, fetchProduct, createProduct, updateProduct, loading } = useProductApi();

const isEdit = computed(() => props.productId != null);

const categories = ref([]);
const form = reactive({
    name: '',
    description: '',
    price: '',
    category_id: '',
});

const fieldErrors = ref({});
const formError = ref('');

function validateClient() {
    fieldErrors.value = {};
    let ok = true;
    if (!form.name.trim()) {
        fieldErrors.value.name = 'Укажите название.';
        ok = false;
    }
    if (!form.category_id) {
        fieldErrors.value.category_id = 'Выберите категорию.';
        ok = false;
    }
    const priceNum = Number(form.price);
    if (form.price === '' || Number.isNaN(priceNum) || priceNum <= 0) {
        fieldErrors.value.price = 'Цена должна быть больше 0.';
        ok = false;
    }

    return ok;
}

async function submit() {
    formError.value = '';
    if (!validateClient()) {
        return;
    }
    const payload = {
        name: form.name.trim(),
        description: form.description.trim() || null,
        price: Number(form.price),
        category_id: Number(form.category_id),
    };
    try {
        if (isEdit.value) {
            await updateProduct(props.productId, payload);
        } else {
            await createProduct(payload);
        }
        router.visit('/admin/products');
    } catch (e) {
        if (e.response?.status === 422) {
            const errs = e.response.data?.errors ?? {};
            fieldErrors.value = Object.fromEntries(
                Object.entries(errs).map(([k, v]) => [k, Array.isArray(v) ? v[0] : String(v)]),
            );
        } else if (e.response?.status === 401) {
            router.visit('/login');
        } else {
            formError.value = e.response?.data?.message ?? 'Не удалось сохранить.';
        }
    }
}

onMounted(async () => {
    if (!isAuthenticated.value) {
        router.visit('/login');

        return;
    }
    try {
        categories.value = await fetchCategories();
    } catch {
        categories.value = [];
    }
    if (isEdit.value) {
        try {
            const p = await fetchProduct(props.productId);
            form.name = p.name;
            form.description = p.description ?? '';
            form.price = String(p.price);
            form.category_id = String(p.category_id);
        } catch {
            formError.value = 'Не удалось загрузить товар.';
        }
    }
});
</script>

<template>
    <MainLayout>
        <div class="mx-auto max-w-xl space-y-6">
            <Link href="/admin/products" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">← К списку</Link>

            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ isEdit ? 'Редактирование' : 'Новый товар' }}</h1>
            </div>

            <form class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" @submit.prevent="submit">
                <p v-if="formError" class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-800">{{ formError }}</p>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Название</label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"
                    />
                    <p v-if="fieldErrors.name" class="mt-1 text-xs text-rose-600">{{ fieldErrors.name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Категория</label>
                    <select
                        v-model="form.category_id"
                        required
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"
                    >
                        <option disabled value="">Выберите…</option>
                        <option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option>
                    </select>
                    <p v-if="fieldErrors.category_id" class="mt-1 text-xs text-rose-600">{{ fieldErrors.category_id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Описание</label>
                    <textarea
                        v-model="form.description"
                        rows="4"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"
                    />
                    <p v-if="fieldErrors.description" class="mt-1 text-xs text-rose-600">{{ fieldErrors.description }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Цена</label>
                    <input
                        v-model="form.price"
                        type="number"
                        step="0.01"
                        min="0.01"
                        required
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"
                    />
                    <p v-if="fieldErrors.price" class="mt-1 text-xs text-rose-600">{{ fieldErrors.price }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="w-full rounded-lg bg-indigo-600 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-60"
                >
                    {{ loading ? 'Сохранение…' : 'Сохранить' }}
                </button>
            </form>
        </div>
    </MainLayout>
</template>
