<script setup>
defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: 'Подтверждение' },
    message: { type: String, default: '' },
    confirmLabel: { type: String, default: 'Удалить' },
    cancelLabel: { type: String, default: 'Отмена' },
});

const emit = defineEmits(['confirm', 'cancel']);

function onConfirm() {
    emit('confirm');
}

function onCancel() {
    emit('cancel');
}
</script>

<template>
    <Teleport to="body">
        <div
            v-if="show"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
        >
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">{{ title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ message }}</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button
                        type="button"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                        @click="onCancel"
                    >
                        {{ cancelLabel }}
                    </button>
                    <button
                        type="button"
                        class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700"
                        @click="onConfirm"
                    >
                        {{ confirmLabel }}
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>
