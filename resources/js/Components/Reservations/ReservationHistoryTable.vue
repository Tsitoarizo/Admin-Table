<script setup>
const props = defineProps({
    reservations: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['cancel-reservation', 'toggle-assignment']);

const statusClasses = {
    confirmed: 'bg-emerald-500 text-white',
    canceled: 'bg-red-500 text-white',
};

const assignmentLabel = (assignment) => {
    return `${assignment.mode === 'auto' ? 'Auto' : 'Manual'} • ${assignment.table}`;
};
</script>

<template>
    <table class="min-w-full border-separate border-spacing-y-3">
        <thead>
            <tr class="text-left text-xs uppercase tracking-[0.24em] text-slate-500">
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Time</th>
                <th class="px-4 py-3">Guests</th>
                <th class="px-4 py-3">Table</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr
                v-for="reservation in reservations"
                :key="reservation.id"
                class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden"
            >
                <td class="px-4 py-4 align-top w-[220px]">
                    <div class="font-semibold text-slate-900">{{ reservation.customerName }}</div>
                    <div class="text-xs text-slate-500">{{ reservation.id }}</div>
                </td>
                <td class="px-4 py-4 align-top font-medium text-slate-700">{{ reservation.phone }}</td>
                <td class="px-4 py-4 align-top text-slate-700">{{ reservation.date }}</td>
                <td class="px-4 py-4 align-top text-slate-700">{{ reservation.time }}</td>
                <td class="px-4 py-4 align-top text-slate-700">{{ reservation.partySize }}</td>
                <td class="px-4 py-4 align-top text-slate-700">{{ assignmentLabel(reservation.tableAssignment) }}</td>
                <td class="px-4 py-4 align-top">
                    <span :class="['inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em]', statusClasses[reservation.status]]">
                        {{ reservation.status === 'confirmed' ? 'Confirmed' : 'Canceled' }}
                    </span>
                </td>
                <td class="px-4 py-4 align-top space-y-2">
                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                        @click="$emit('toggle-assignment', reservation.id)"
                    >
                        Toggle table mode
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-2xl bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700"
                        @click="$emit('cancel-reservation', reservation.id)"
                        :disabled="reservation.status === 'canceled'"
                    >
                        Cancel
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</template>
