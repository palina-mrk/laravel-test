<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useAuth } from '../composables/useAuth';

const page = usePage();
const { isAuthenticated, logout } = useAuth();

const isAdmin = computed(() => page.url.startsWith('/admin'));
const isLogin = computed(() => page.url.startsWith('/login'));

async function onLogout() {
    await logout();
    window.location.href = '/';
}
</script>

<template>
    <div class="min-h-screen">
        <header class="border-b border-slate-200 bg-white/80 backdrop-blur">
            <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-4">
                <Link href="/" class="text-lg font-semibold text-indigo-700">Каталог</Link>
                <nav class="flex flex-wrap items-center gap-3 text-sm font-medium">
                    <Link href="/" class="text-slate-600 hover:text-indigo-600">Товары</Link>
                    <template v-if="isAuthenticated">
                        <template v-if="isAdmin || isLogin">
                            <Link href="/admin/products" class="text-slate-600 hover:text-indigo-600">Управление товарами</Link>
                            <button
                                type="button"
                                class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-700 hover:bg-slate-200"
                                @click="onLogout"
                            >
                                Выход
                            </button>
                        </template>
                        <template v-else>
                            <Link href="/admin/products" class="text-slate-600 hover:text-indigo-600">Админ-панель</Link>
                            <button
                                type="button"
                                class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-700 hover:bg-slate-200"
                                @click="onLogout"
                            >
                                Выход
                            </button>
                        </template>
                    </template>
                    <Link v-else href="/login" class="text-slate-600 hover:text-indigo-600">Вход</Link>
                </nav>
            </div>
        </header>
        <main class="mx-auto max-w-5xl px-4 py-8">
            <slot />
        </main>
    </div>
</template>
