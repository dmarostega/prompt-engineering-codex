<script setup>
import { useForm } from '@inertiajs/vue3';
import AppShell from '../../Components/AppShell.vue';

defineProps({ products: Array });

const form = useForm({
    name: '',
    category: '',
    internal_code: '',
    default_unit: 'un',
});

const submit = () => form.post('/products', {
    onSuccess: () => form.reset('name', 'category', 'internal_code'),
});
</script>

<template>
    <AppShell title="Produtos">
        <section class="grid gap-6 lg:grid-cols-[360px_1fr]">
            <form class="card space-y-3" @submit.prevent="submit">
                <h2 class="text-lg font-bold">Novo produto</h2>
                <input v-model="form.name" class="w-full rounded-lg border p-2" placeholder="Nome do produto" required>
                <input v-model="form.category" class="w-full rounded-lg border p-2" placeholder="Categoria opcional">
                <input v-model="form.internal_code" class="w-full rounded-lg border p-2" placeholder="Código interno opcional">
                <input v-model="form.default_unit" class="w-full rounded-lg border p-2" placeholder="Unidade" required>
                <button class="btn-primary" type="submit" :disabled="form.processing">Cadastrar</button>
            </form>

            <div class="card">
                <h2 class="mb-4 text-lg font-bold">Produtos cadastrados</h2>
                <ul class="divide-y divide-slate-100">
                    <li v-for="product in products" :key="product.id" class="flex items-center justify-between py-3">
                        <div>
                            <p class="font-semibold">{{ product.name }}</p>
                            <p class="text-sm text-slate-500">{{ product.category || 'Sem categoria' }} · {{ product.default_unit }}</p>
                        </div>
                        <span class="text-sm text-slate-500">{{ product.active_batches_count }} lotes ativos</span>
                    </li>
                </ul>
            </div>
        </section>
    </AppShell>
</template>
