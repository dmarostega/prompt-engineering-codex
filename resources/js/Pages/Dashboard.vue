<script setup>
import AppShell from '../Components/AppShell.vue';

const props = defineProps({
    store: Object,
    summary: Object,
    batches: Array,
    criticalText: String,
    alertDays: Number,
});

const labels = {
    expired: 'Vencido',
    today: 'Vence hoje',
    warning: `Próx. ${props.alertDays} dias`,
    ok: 'Ok',
};

const badgeClass = (urgency) => ({
    expired: 'bg-red-100 text-red-800',
    today: 'bg-orange-100 text-orange-800',
    warning: 'bg-yellow-100 text-yellow-800',
    ok: 'bg-emerald-100 text-emerald-800',
}[urgency] || 'bg-slate-100 text-slate-700');
</script>

<template>
    <AppShell title="Painel de validade">
        <section class="mb-6 grid gap-4 md:grid-cols-4">
            <article v-for="(count, key) in summary" :key="key" class="card">
                <p class="text-sm text-slate-500">{{ labels[key] }}</p>
                <p class="mt-2 text-3xl font-bold">{{ count }}</p>
            </article>
        </section>

        <section class="grid gap-6 lg:grid-cols-[1fr_360px]">
            <div class="card">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold">Próximos vencimentos</h2>
                        <p class="text-sm text-slate-500">Lista priorizada para {{ store.name }}.</p>
                    </div>
                    <a class="btn-secondary" href="/exports/batches.csv">Exportar CSV</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b text-slate-500">
                            <tr>
                                <th class="py-2">Produto</th>
                                <th>Qtd.</th>
                                <th>Local</th>
                                <th>Validade</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="batch in batches" :key="batch.id" class="border-b border-slate-100">
                                <td class="py-3 font-medium">{{ batch.product }}</td>
                                <td>{{ batch.quantity }} {{ batch.unit }}</td>
                                <td>{{ batch.storage_location || '-' }}</td>
                                <td>{{ batch.expires_at }}</td>
                                <td><span class="rounded-full px-2 py-1 text-xs font-semibold" :class="badgeClass(batch.urgency)">{{ batch.urgency }}</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <aside class="card">
                <h2 class="text-lg font-bold">Texto para WhatsApp</h2>
                <p class="mb-3 text-sm text-slate-500">Copie e envie para a equipe revisar itens críticos.</p>
                <textarea class="h-72 w-full rounded-xl border border-slate-300 p-3 text-sm" readonly :value="criticalText" />
            </aside>
        </section>
    </AppShell>
</template>
