<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="min-h-screen">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Validade Alerta</p>
                    <h1 class="text-xl font-bold text-slate-950">{{ title }}</h1>
                </div>
                <nav class="flex gap-2 text-sm">
                    <Link class="btn-secondary" href="/">Dashboard</Link>
                    <Link class="btn-secondary" href="/products">Produtos</Link>
                    <Link class="btn-secondary" href="/batches">Lotes</Link>
                    <Link as="button" class="btn-secondary" href="/logout" method="post">Sair</Link>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-6">
            <slot />
        </main>
    </div>
</template>
