<script setup>
const props = defineProps({
    status: { type: String, required: true },
    search: { type: String, required: true },
    statusOptions: { type: Array, required: true },
});

const emit = defineEmits(['update:status', 'update:search']);

const updateStatus = (event) => {
    emit('update:status', event.target.value);
};

const updateSearch = (event) => {
    emit('update:search', event.target.value);
};
</script>

<template>
    <div class="bg-white rounded-3xl shadow-sm p-6">
        <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_320px] items-end">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Search reservations</label>
                <input
                    type="text"
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-400"
                    :value="search"
                    @input="updateSearch"
                    placeholder="Search by name, phone, date or table"
                />
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                <select
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-400"
                    :value="status"
                    @change="updateStatus"
                >
                    <option v-for="option in statusOptions" :key="option.value" :value="option.value">
                        {{ option.label }}
                    </option>
                </select>
            </div>
        </div>
    </div>
</template>
