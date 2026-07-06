<script setup>
import FloorMapTableCard from './FloorMapTableCard.vue';

const props = defineProps({
    tables: { type: Array, required: true },
});

const statusStyles = {
    free: 'bg-emerald-500 text-white',
    reserved: 'bg-amber-500 text-white',
    occupied: 'bg-red-500 text-white',
    cleaning: 'bg-orange-500 text-white',
    off: 'bg-slate-500 text-white',
};

/** Classe de style calculée pour chaque statut de table. */
const statusClass = (status) => statusStyles[status] || 'bg-slate-400 text-white';
</script>

<template>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <template v-for="table in tables" :key="table.id">
            <FloorMapTableCard :table="table" :statusClass="statusClass(table.status)" />
        </template>
    </div>
</template>
