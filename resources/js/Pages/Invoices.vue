<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    invoices: { type: Array, default: () => [] },
    totalTtc: { type: Number, default: 0 },
    isAdmin: { type: Boolean, default: false },
    periods: { type: Object, default: () => ({ years: [], months: [] }) },
});
import { ref } from 'vue';
const period = ref('tout');
const monthLabel = (m) => new Date(m + '-01T12:00:00').toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });
const exportUrl = () => route('invoices.export', { periode: period.value });

const fmt = (n) => new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(n || 0);
const fmtDate = (d) => d ? new Date(d).toLocaleDateString('fr-FR', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';
const statusStyle = (s) => ({
    paid: 'bg-emerald-500/15 text-emerald-300',
    pending: 'bg-amber-500/15 text-amber-300',
    refunded: 'bg-white/10 text-slate-400',
    failed: 'bg-rose-500/15 text-rose-300',
}[s] || 'bg-white/10 text-slate-400');
const statusLabel = (s) => ({ paid: 'Payée', pending: 'En attente', refunded: 'Remboursée', failed: 'Échouée' }[s] || s);
</script>

<template>
    <Head title="Mes factures" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="font-display text-3xl font-bold tracking-tight text-white">{{ isAdmin ? 'Factures clients' : 'Mes factures' }}</h1>
                    <p class="mt-1 text-sm text-slate-400">{{ isAdmin ? 'Toutes les factures émises, à télécharger pour la comptabilité.' : 'Historique de vos paiements et abonnements.' }}</p>
                </div>
                <div class="glass rounded-2xl px-5 py-3 text-right">
                    <p class="text-xs text-slate-400">Total réglé</p>
                    <p class="font-display text-2xl font-bold text-white">{{ fmt(totalTtc) }}</p>
                </div>
            </div>
        </template>

        <div v-if="invoices.length" class="glass mb-4 flex flex-wrap items-center gap-3 rounded-2xl p-4">
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-white">Pour la comptabilité</p>
                <p class="text-xs text-slate-400">Une archive ZIP avec chaque facture en PDF et le journal des ventes (CSV, s'ouvre dans Excel).</p>
            </div>
            <select v-model="period" class="field !w-auto !py-2 text-sm" aria-label="Période">
                <option value="tout">Toutes les factures</option>
                <option v-for="y in periods.years" :key="y" :value="y">Année {{ y }}</option>
                <option v-for="m in periods.months" :key="m" :value="m">{{ monthLabel(m) }}</option>
            </select>
            <a :href="exportUrl()" class="btn-brand !py-2 text-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                Tout télécharger
            </a>
        </div>

        <div v-if="invoices.length" class="glass overflow-hidden rounded-2xl">
            <table class="w-full text-sm">
                <thead class="border-b border-white/[0.06] text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Facture</th>
                        <th class="px-5 py-3 font-semibold">Objet</th>
                        <th class="hidden px-5 py-3 font-semibold sm:table-cell">Date</th>
                        <th class="px-5 py-3 text-right font-semibold">Montant TTC</th>
                        <th class="px-5 py-3 text-center font-semibold">Statut</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    <tr v-for="i in invoices" :key="i.id" class="transition hover:bg-white/[0.02]">
                        <td class="px-5 py-4 font-mono text-xs text-slate-300">{{ i.number }}</td>
                        <td class="px-5 py-4">
                            <span class="text-white">{{ i.label }}</span>
                            <span v-if="isAdmin && i.site_slug" class="block text-xs text-slate-500">{{ i.site_slug }}</span>
                        </td>
                        <td class="hidden px-5 py-4 text-slate-400 sm:table-cell">{{ fmtDate(i.issued_at) }}</td>
                        <td class="px-5 py-4 text-right font-semibold text-white">{{ fmt(i.amount_ttc) }}</td>
                        <td class="px-5 py-4 text-center"><span class="chip" :class="statusStyle(i.status)">{{ statusLabel(i.status) }}</span></td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                <a :href="route('invoices.show', i.id)" target="_blank" rel="noopener" class="text-xs text-slate-400 hover:text-white">Voir</a>
                                <a :href="route('invoices.pdf', i.id)" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-400 hover:text-brand-300" :title="'Télécharger ' + i.number + ' en PDF'"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>PDF</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-else class="glass rounded-2xl p-10 text-center">
            <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-full bg-white/5 text-2xl">🧾</div>
            <p class="font-display text-lg font-bold text-white">Aucune facture pour l'instant</p>
            <p class="mx-auto mt-2 max-w-sm text-sm text-slate-400">Vos factures apparaîtront ici dès votre première mise en ligne.</p>
        </div>
    </AuthenticatedLayout>
</template>
