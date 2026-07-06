<script setup>
const props = defineProps({
    waitingList: {
        type: Array,
        required: true,
    },
});

/** Generates a readable label for the client's waiting status. */
const statusLabel = (status) => {
    switch (status) {
        case 'waiting':
            return 'Waiting';
        case 'called':
            return 'Called';
        case 'seated':
            return 'Seated';
        default:
            return 'Waiting';
    }
};

/** Classe CSS pour la pastille de statut d'attente. */
const statusClass = (status) => {
    switch (status) {
        case 'waiting':
            return 'bg-amber-500 text-white';
        case 'called':
            return 'bg-emerald-500 text-white';
        case 'seated':
            return 'bg-slate-500 text-white';
        default:
            return 'bg-slate-400 text-white';
    }
};
</script>

<template>
    <div class="rounded-3xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Waiting list</p>
                <h3 class="text-2xl font-semibold text-slate-900">Waiting customers</h3>
            </div>
            <div class="rounded-full bg-slate-100 px-3 py-2 text-sm font-medium text-slate-600">
                {{ waitingList.length }} parties
            </div>
        </div>

        <div class="space-y-4">
            <template v-if="waitingList.length">
                <div v-for="client in waitingList" :key="client.id" class="rounded-3xl border border-slate-100 p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-slate-900">{{ client.name }}</p>
                            <p class="text-sm text-slate-500">{{ client.partySize }} guests • {{ client.waitMinutes }} min</p>
                        </div>
                        <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.22em]', statusClass(client.status)]">
                            {{ statusLabel(client.status) }}
                        </span>
                    </div>
                </div>
            </template>

            <div v-else class="rounded-3xl border border-slate-100 bg-slate-50 p-4 text-sm text-slate-600">
                No waiting parties at the moment.
            </div>
        </div>
    </div>
</template>
