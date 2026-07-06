<script setup>
import { computed, reactive, ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import FloorMapFilters from '@/Components/FloorMap/FloorMapFilters.vue';
import FloorMapSummary from '@/Components/FloorMap/FloorMapSummary.vue';
import FloorMapBoard from '@/Components/FloorMap/FloorMapBoard.vue';
import FloorMapLegend from '@/Components/FloorMap/FloorMapLegend.vue';
import FloorMapWaitingList from '@/Components/FloorMap/FloorMapWaitingList.vue';

const props = defineProps({
    tables: {
        type: Array,
        default: () => [],
    },
});

/**
 * État local des filtres de la carte.
 * zone: zone de service sélectionnée.
 * capacity: capacité minimale sélectionnée.
 */
const filters = reactive({
    zone: 'all',
    capacity: 0,
    status: 'all',
});

/** Liste des tables visibles dans la salle. */
const tables = ref(
    props.tables.map((table) => ({
        id: table.id,
        title: table.numero_table,
        status: table.statut === 'libre' ? 'free' : table.statut === 'occupee' ? 'occupied' : 'reserved',
        capacity: Number(table.capacite),
        category: table.emplacement?.toLowerCase().includes('vip') ? 'VIP' : table.emplacement?.toLowerCase().includes('gold') ? 'Gold' : 'Standard',
        type: Number(table.capacite) >= 6 ? 'banquet' : 'table',
    }))
);

/**
 * Détermine si une table doit être affichée selon les filtres.
 * @param {Object} table
 * @returns {boolean}
 */
const matchesFilters = (table) => {
    const zoneMatch = filters.zone === 'all' || table.category === filters.zone;
    const capacityMatch = filters.capacity === 0 || table.capacity >= filters.capacity;
    const statusMatch = filters.status === 'all' || table.status === filters.status;

    return zoneMatch && capacityMatch && statusMatch;
};

/** Liste des tables filtrées pour l'affichage. */
const filteredTables = computed(() => tables.value.filter(matchesFilters));

/** Liste d'attente des clients. */
const waitingList = ref([
    { id: 'W1', name: 'Famille Martin', partySize: 4, waitMinutes: 8, status: 'waiting' },
    { id: 'W2', name: 'Couple Dupont', partySize: 2, waitMinutes: 12, status: 'waiting' },
    { id: 'W3', name: 'Groupe Leblanc', partySize: 6, waitMinutes: 20, status: 'called' },
]);

/** Données de résumé calculées pour la barre de statistiques. */
const summary = computed(() => {
    const total = filteredTables.value.length;
    const used = filteredTables.value.filter((table) => table.status === 'occupied').length;
    const reservations = filteredTables.value.filter((table) => table.status === 'reserved').length;
    const free = filteredTables.value.filter((table) => table.status === 'free').length;

    return {
        total,
        occupied: used,
        reserved: reservations,
        free,
        waiting: waitingList.value.length,
        occupancyRate: total ? Math.round((used / total) * 100) : 0,
    };
});

/** Valeurs disponibles pour le sélecteur de zone. */
const zones = ['all', 'Standard', 'Gold', 'VIP'];

/** Valeurs disponibles pour le filtre de statut. */
const statuses = ['all', 'free', 'reserved', 'occupied', 'cleaning', 'off'];

/** Capacités proposées dans le filtre. */
const capacities = [0, 2, 4, 6];
</script>

<template>
    <AppLayout title="Interactive Floor Map">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Interactive Floor Map</h2>
        </template>

        <div class="min-h-screen bg-slate-50">
            <div class="mx-auto w-full max-w-none px-0">
                <div class="grid gap-0 lg:grid-cols-[minmax(280px,320px)_minmax(0,1fr)_minmax(280px,320px)] lg:min-h-[calc(100vh-4rem)]">
                    <section class="flex flex-col gap-6 border-b border-slate-200 bg-slate-50 p-4 sm:p-6 lg:border-b-0 lg:border-r lg:p-6">
                        <FloorMapSummary :summary="summary" />
                        <FloorMapFilters
                            :zone="filters.zone"
                            :capacity="filters.capacity"
                            :status="filters.status"
                            :zones="zones"
                            :statuses="statuses"
                            :capacities="capacities"
                            @update:zone="(value) => filters.zone = value"
                            @update:capacity="(value) => filters.capacity = value"
                            @update:status="(value) => filters.status = value"
                        />
                    </section>

                    <section class="flex flex-col bg-white p-4 sm:p-6 lg:p-6">
                        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Active view</p>
                                <h3 class="text-2xl font-semibold text-slate-900">Floor Plan</h3>
                            </div>
                            <div class="rounded-full bg-slate-100 px-3 py-2 text-sm font-medium text-slate-600">{{ filteredTables.length }} tables</div>
                        </div>
                        <div class="flex-1 rounded-[2rem] border border-slate-100 bg-gradient-to-br from-slate-50 to-white p-3 sm:p-4 lg:p-6">
                            <FloorMapBoard :tables="filteredTables" />
                        </div>
                    </section>

                    <section class="flex flex-col gap-6 border-t border-slate-200 bg-slate-50/80 p-4 sm:p-6 lg:border-l lg:border-t-0 lg:p-6">
                        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                            <FloorMapLegend
                                :activeZone="filters.zone"
                                :activeStatus="filters.status"
                                @update:zone="(value) => filters.zone = value"
                                @update:status="(value) => filters.status = value"
                            />
                        </div>
                        <FloorMapWaitingList :waitingList="waitingList" />
                        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                            <h3 class="mb-4 text-lg font-semibold text-slate-900">Instructions</h3>
                            <p class="text-sm leading-6 text-slate-600">
                                Select an area, status, or capacity to filter tables. The state updates live and the floor plan remains responsive.
                            </p>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
