<script setup>
import { router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import MainLayout from '../../Layouts/MainLayout.vue';
import { useAuth } from '../../composables/useAuth';

const { login } = useAuth();

const form = reactive({
    email: '',
    password: '',
});

const submitting = ref(false);
const formError = ref('');

async function submit() {
    formError.value = '';
    submitting.value = true;
    try {
        await login(form.email, form.password);
        router.visit('/admin/products');
    } catch (e) {
        formError.value = e.response?.data?.message ?? 'Не удалось войти.';
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <MainLayout>
        <div class="mx-auto max-w-md space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Вход</h1>
                <p class="mt-1 text-sm text-slate-600">Используйте учётную запись администратора.</p>
            </div>

            <form class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" @submit.prevent="submit">
                <p v-if="formError" class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-800">{{ formError }}</p>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="username"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"
                    />
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Пароль</label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"
                    />
                </div>
                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full rounded-lg bg-indigo-600 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-60"
                >
                    {{ submitting ? 'Вход…' : 'Войти' }}
                </button>
            </form>
        </div>
    </MainLayout>
</template>
