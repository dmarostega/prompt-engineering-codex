<script setup>
import { router, useForm } from '@inertiajs/vue3';
import AppShell from '../../Components/AppShell.vue';

const props = defineProps({
    products: Array,
    batches: Object,
});

const form = useForm({
    product_id: props.products[0]?.id || '',
    quantity: 1,
    unit: props.products[0]?.default_unit || 'un',
    storage_location: '',
    received_at: '',
    expires_at: '',
    notes: '',
});

const submit = () => form.post('/batches', {
    onSuccess: () => form.reset('quantity', 'storage_location', 'received_at', 'expires_at', 'notes'),
});

const closeBatch = (batch, action) => router.patch(`/batches/${batch.id}/${action}`);
</script>

<template>
    <AppShell title="Lotes">
        <section class="grid gap-6 lg:grid-cols-[360px_1fr]">
            <form class="card space-y-3" @submit.prevent="submit">
                <h2 class="text-lg font-bold">Novo lote</h2>
                <select v-model="form.product_id" class="w-full rounded-lg border p-2" required>
                    <option value="" disabled>Selecione um produto</option>
                    <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <input v-model="form.quantity" class="rounded-lg border p-2" min="0.001" step="0.001" type="number" required>
                    <input v-model="form.unit" class="rounded-lg border p-2" placeholder="un" required>
                </div>
                <input v-model="form.storage_location" class="w-full rounded-lg border p-2" placeholder="Local: freezer, prateleira...">
                <label class="block text-sm font-medium">Entrada<input v-model="form.received_at" class="mt-1 w-full rounded-lg border p-2" type="date"></label>
                <label class="block text-sm font-medium">Validade<input v-model="form.expires_at" class="mt-1 w-full rounded-lg border p-2" type="date" required></label>
                <textarea v-model="form.notes" class="w-full rounded-lg border p-2" placeholder="Observações" />
                <button class="btn-primary" type="submit" :disabled="form.processing">Cadastrar lote</button>
            </form>

            <div class="card">
                <h2 class="mb-4 text-lg font-bold">Lotes ativos</h2>
                <ul class="divide-y divide-slate-100">
                    <li v-for="batch in batches.data" :key="batch.id" class="flex items-center justify-between gap-4 py-3">
                        <div>
                            <p class="font-semibold">{{ batch.product }}</p>
                            <p class="text-sm text-slate-500">{{ batch.quantity }} {{ batch.unit }} · {{ batch.storage_location || 'sem local' }} · vence {{ batch.expires_at }}</p>
                        </div>
                        <div class="flex gap-2">
                            <button class="btn-secondary" type="button" @click="closeBatch(batch, 'sold')">Vendido</button>
                            <button class="btn-secondary" type="button" @click="closeBatch(batch, 'discard')">Descartar</button>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
    </AppShell>
</template>
