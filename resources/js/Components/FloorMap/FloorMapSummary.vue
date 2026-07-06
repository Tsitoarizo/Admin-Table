<script setup>
import { computed } from 'vue';

const props = defineProps({
    summary: {
        type: Object,
        required: true,
    },
});

/** Donnée de carte réutilisable pour les statistiques de salle. */
const cards = computed(() => [
    { label: 'Visible tables', value: props.summary.total, color: 'bg-slate-900' },
    { label: 'Free tables', value: props.summary.free, color: 'bg-emerald-500' },
    { label: 'Reserved', value: props.summary.reserved, color: 'bg-amber-500' },
    { label: 'Occupied', value: props.summary.occupied, color: 'bg-red-500' },
    { label: 'Waiting', value: props.summary.waiting ?? 0, color: 'bg-cyan-500' },
]);
</script>

<template>
    <div class="rounded-3xl bg-white p-4 shadow-sm sm:p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Summary</p>
                <h3 class="text-2xl font-semibold text-slate-900">Floor Statistics</h3>
            </div>
            <div class="text-right">
                <div class="text-xs uppercase tracking-[0.22em] text-slate-400">Taux d’occupation</div>
                <div class="text-3xl font-semibold text-slate-900">{{ summary.occupancyRate }}%</div>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-2">
            <template v-for="card in cards" :key="card.label">
                <div class="rounded-3xl border border-slate-100 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-600">{{ card.label }}</span>
                        <span :class="['inline-flex h-3 w-3 rounded-full', card.color]" />
                    </div>
                    <div class="mt-4 text-3xl font-semibold text-slate-900">{{ card.value }}</div>
                </div>
            </template>
        </div>
    </div>
</template>
