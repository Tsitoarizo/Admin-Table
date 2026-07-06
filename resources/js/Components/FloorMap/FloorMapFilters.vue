<script setup>
const props = defineProps({
    zone: { type: String, required: true },
    status: { type: String, required: true },
    capacity: { type: Number, required: true },
    zones: { type: Array, required: true },
    statuses: { type: Array, required: true },
    capacities: { type: Array, required: true },
});

const emit = defineEmits(['update:zone', 'update:status', 'update:capacity']);

/** Émet la nouvelle zone sélectionnée. */
const updateZone = (event) => {
    emit('update:zone', event.target.value);
};

/** Émet la nouvelle capacité minimale sélectionnée. */
const updateCapacity = (event) => {
    emit('update:capacity', Number(event.target.value));
};

/** Émet le nouveau statut sélectionné. */
const updateStatus = (value) => {
    emit('update:status', value);
};
</script>

<template>
    <div class="rounded-3xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-6">
            <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Filtrer</p>
            <h3 class="text-2xl font-semibold text-slate-900">Sélectionner une zone</h3>
        </div>

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Service area</label>
                <select class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-400" :value="zone" @change="updateZone">
                    <option value="all">All areas</option>
                    <option v-for="value in zones" :key="value" :value="value">{{ value }}</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                    <button
                        v-for="value in statuses"
                        :key="value"
                        type="button"
                        @click="updateStatus(value)"
                        :class="[
                            'rounded-2xl px-3 py-2 text-sm font-semibold transition',
                            value === status ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200',
                        ]"
                    >
                        {{ value === 'all' ? 'All' : value === 'free' ? 'Free' : value === 'reserved' ? 'Reserved' : value === 'occupied' ? 'Occupied' : value === 'cleaning' ? 'Cleaning' : 'Out of service' }}
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Minimum capacity</label>
                <select class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-400" :value="capacity" @change="updateCapacity">
                    <option value="0">No filter</option>
                    <option v-for="value in capacities" :key="value" :value="value">{{ value }}+ covers</option>
                </select>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-slate-50 p-4 text-sm text-slate-600">
                Choisissez une zone et une capacité pour mettre à jour la carte en temps réel. Le rendu reste propre et lisible même demain.
            </div>
        </div>
    </div>
</template>
