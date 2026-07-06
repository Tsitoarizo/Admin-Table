<script setup>
import { computed, reactive, ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ReservationHistoryFilters from '@/Components/Reservations/ReservationHistoryFilters.vue';
import ReservationHistoryTable from '@/Components/Reservations/ReservationHistoryTable.vue';

const filters = reactive({
    status: 'all',
    search: '',
});

const reservations = ref([
    {
        id: 'R001',
        customerName: 'Alice Martin',
        phone: '+33 6 12 34 56 78',
        date: '2026-07-12',
        time: '19:00',
        partySize: 4,
        tableAssignment: { mode: 'auto', table: 'T4' },
        status: 'confirmed',
    },
    {
        id: 'R002',
        customerName: 'Thomas Bernard',
        phone: '+33 6 87 65 43 21',
        date: '2026-07-12',
        time: '20:30',
        partySize: 2,
        tableAssignment: { mode: 'manual', table: 'G2' },
        status: 'confirmed',
    },
    {
        id: 'R003',
        customerName: 'Emma Dupont',
        phone: '+33 6 22 11 33 44',
        date: '2026-07-13',
        time: '18:45',
        partySize: 5,
        tableAssignment: { mode: 'auto', table: 'M1' },
        status: 'canceled',
    },
]);

const statusOptions = [
    { value: 'all', label: 'All' },
    { value: 'confirmed', label: 'Confirmed' },
    { value: 'canceled', label: 'Canceled' },
];

const filteredReservations = computed(() => {
    return reservations.value.filter((reservation) => {
        const matchesStatus = filters.status === 'all' || reservation.status === filters.status;
        const matchesSearch = filters.search.trim() === '' || [
            reservation.customerName,
            reservation.phone,
            reservation.date,
            reservation.time,
            reservation.tableAssignment.table,
        ].some((field) => field.toLowerCase().includes(filters.search.toLowerCase()));

        return matchesStatus && matchesSearch;
    });
});

const cancelReservation = (id) => {
    const reservation = reservations.value.find((item) => item.id === id);
    if (reservation) {
        reservation.status = 'canceled';
    }
};

const toggleAssignmentMode = (id) => {
    const reservation = reservations.value.find((item) => item.id === id);
    if (!reservation) return;
    if (reservation.tableAssignment.mode === 'auto') {
        reservation.tableAssignment.mode = 'manual';
        reservation.tableAssignment.table = reservation.tableAssignment.table || 'TBD';
    } else {
        reservation.tableAssignment.mode = 'auto';
    }
};
</script>

<template>
    <AppLayout title="Reservation history">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reservation History</h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6">
                    <ReservationHistoryFilters
                        :status="filters.status"
                        :search="filters.search"
                        :statusOptions="statusOptions"
                        @update:status="(value) => filters.status = value"
                        @update:search="(value) => filters.search = value"
                    />

                    <div class="bg-white rounded-3xl shadow-sm p-6 overflow-x-auto">
                        <h3 class="text-2xl font-semibold text-slate-900 mb-4">Reservation overview</h3>
                        <ReservationHistoryTable
                            :reservations="filteredReservations"
                            @cancel-reservation="cancelReservation"
                            @toggle-assignment="toggleAssignmentMode"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
