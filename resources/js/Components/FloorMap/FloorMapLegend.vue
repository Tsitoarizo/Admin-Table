<script setup>
const props = defineProps({
    activeZone: {
        type: String,
        default: 'all',
    },
    activeStatus: {
        type: String,
        default: 'all',
    },
});

const emit = defineEmits(['update:zone', 'update:status']);

const statuses = [
    { label: 'All', color: 'bg-slate-900', value: 'all' },
    { label: 'Free', color: 'bg-emerald-500', value: 'free' },
    { label: 'Reserved', color: 'bg-amber-500', value: 'reserved' },
    { label: 'Occupied', color: 'bg-red-500', value: 'occupied' },
    { label: 'Cleaning', color: 'bg-orange-500', value: 'cleaning' },
    { label: 'Out of service', color: 'bg-slate-500', value: 'off' },
];

const categories = [
    { label: 'All', color: 'bg-slate-900', value: 'all' },
    { label: 'Standard', color: 'bg-slate-600', value: 'Standard' },
    { label: 'Gold zone', color: 'bg-yellow-500', value: 'Gold' },
    { label: 'VIP area', color: 'bg-cyan-500', value: 'VIP' },
];

const selectZone = (zone) => {
    emit('update:zone', zone);
};

const selectStatus = (status) => {
    emit('update:status', status);
};
</script>

<template>
    <div class="w-full">
        <h3 class="mb-4 text-2xl font-semibold text-slate-900">Status legend</h3>

        <div class="space-y-3">
            <button
                v-for="item in statuses"
                :key="item.label"
                type="button"
                @click="selectStatus(item.value)"
                class="relative z-10 flex w-full cursor-pointer items-center gap-3 rounded-3xl border px-4 py-4 text-left transition focus:outline-none focus:ring-2 focus:ring-slate-300"
                :class="[
                    props.activeStatus === item.value ? 'border-slate-900 bg-slate-100' : 'border-slate-100 bg-white hover:bg-slate-50',
                ]"
            >
                <span :class="['h-3 w-3 rounded-full', item.color]" />
                <span class="text-sm font-medium text-slate-700">{{ item.label }}</span>
            </button>
        </div>

        <div class="mt-8">
            <h4 class="mb-3 text-lg font-semibold text-slate-900">Categories</h4>
            <div class="space-y-3">
                <button
                    v-for="item in categories"
                    :key="item.label"
                    type="button"
                    @click="selectZone(item.value)"
                    class="relative z-10 flex w-full cursor-pointer items-center gap-3 rounded-3xl border px-4 py-4 text-left transition focus:outline-none focus:ring-2 focus:ring-slate-300"
                    :class="[
                        props.activeZone === item.value ? 'border-slate-900 bg-slate-100' : 'border-slate-100 bg-white hover:bg-slate-50',
                    ]"
                >
                    <span :class="['h-3 w-3 rounded-full', item.color]" />
                    <span class="text-sm font-medium text-slate-700">{{ item.label }}</span>
                </button>
            </div>
        </div>
    </div>
</template>
