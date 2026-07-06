<script setup>
const props = defineProps({
    table: {
        type: Object,
        required: true,
    },
    statusClass: {
        type: String,
        required: true,
    },
});

/** Classe utilitaire qui rend la table plus visible selon son type. */
const shapeClasses = {
    table: 'rounded-full h-28',
    banquet: 'rounded-3xl h-28',
};

const designVariants = [
    'from-slate-100 to-slate-200',
    'from-cyan-100 via-blue-100 to-slate-100',
    'from-amber-100 via-orange-100 to-rose-100',
    'from-emerald-100 via-lime-100 to-cyan-100',
    'from-violet-100 via-fuchsia-100 to-pink-100',
    'from-lime-100 via-emerald-100 to-teal-100',
    'from-rose-100 via-purple-100 to-slate-100',
];

const getDesignVariant = (title) => {
    const index = title
        .split('')
        .reduce((sum, char) => sum + char.charCodeAt(0), 0) % designVariants.length;

    return designVariants[index];
};
</script>

<template>
    <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.24em] text-slate-400">{{ table.category }}</p>
                <h4 class="text-xl font-semibold text-slate-900">{{ table.title }}</h4>
            </div>
            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-slate-600">
                {{ table.capacity }} guests
            </span>
        </div>

        <div class="mt-4 flex items-center justify-between gap-3">
            <div class="flex-1">
                <div :class="['relative flex h-28 items-center justify-center overflow-hidden border border-slate-200 bg-gradient-to-br', shapeClasses[table.type], getDesignVariant(table.title)]">
                    <div class="absolute inset-x-0 top-0 h-1/3 opacity-50 bg-white/70 blur-xl"></div>
                    <div class="absolute inset-y-0 left-0 w-1/4 opacity-40 bg-white/80 blur-2xl"></div>
                    <span :class="['relative inline-flex items-center justify-center rounded-full px-4 py-2 text-sm font-semibold shadow-sm', statusClass]">
                        {{ table.status === 'free' ? 'Free' : table.status === 'reserved' ? 'Reserved' : table.status === 'occupied' ? 'Occupied' : table.status === 'cleaning' ? 'Cleaning' : 'Out of service' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
