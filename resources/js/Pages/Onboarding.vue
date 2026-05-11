<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    segment: 'Padaria',
    alert_days: 7,
});

const submit = () => form.post('/onboarding');
</script>

<template>
    <main class="mx-auto flex min-h-screen max-w-lg items-center px-4">
        <form class="card w-full space-y-4" @submit.prevent="submit">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Validade Alerta</p>
                <h1 class="text-2xl font-bold">Configure sua loja</h1>
                <p class="text-sm text-slate-500">Leva menos de um minuto. Depois você já cadastra produtos e lotes.</p>
            </div>

            <label class="block text-sm font-medium">Nome da loja<input v-model="form.name" class="mt-1 w-full rounded-lg border p-2" required></label>
            <label class="block text-sm font-medium">Segmento<input v-model="form.segment" class="mt-1 w-full rounded-lg border p-2"></label>
            <label class="block text-sm font-medium">Alertar com quantos dias?<input v-model="form.alert_days" class="mt-1 w-full rounded-lg border p-2" max="30" min="1" type="number"></label>

            <button class="btn-primary w-full" type="submit" :disabled="form.processing">Começar</button>
        </form>
    </main>
</template>
