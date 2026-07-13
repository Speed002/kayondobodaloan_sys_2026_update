<script setup>
import { ref } from 'vue';
import { PencilIcon, CheckIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    loan: Object,
});
const fields = [
    { key: 'initial_deposit', label: 'Initial Deposit', type: 'number' },
    { key: 'weekly_deposit', label: 'Weekly Deposit', type: 'number' },
    { key: 'agreed_months', label: 'Agreed Months', type: 'number' },
    { key: 'total_weeks', label: 'Total Weeks', type: 'number' },
    { key: 'selling_price', label: 'Selling Price', type: 'number' },
    { key: 'starting_week_date', label: 'Starting Week Date', type: 'date' },
    { key: 'agreement_place', label: 'Place of Agreement', type: 'text' },
];
const form = useForm(
    Object.fromEntries(
        fields.map(field => [field.key, props.loan[0][field.key] ?? ''])
    )
);

const editingField = ref(null);

const moneyFields = [
    'initial_deposit',
    'weekly_deposit',
    'selling_price'
];

const startEditing = (field) => {
    form[field] = props.loan[0][field];
    editingField.value = field;
};

const cancelEditing = () => {
    editingField.value = null;
};

const saveEditing = (field) => {
    form.patch(
        route('update.client.loan-info', [props.loan[0].id, field]),
        {
            preserveScroll: true,
            onSuccess: () => {
                editingField.value = null;
            }
        }
    );
};
</script>

<template>
    <div class="w-full space-y-4">
        <!-- {{ loan[0].id }} -->
        <p class="font-bold tracking-tight">
            💰 Loan information
        </p>
        <div class="w-full h-[250px] overflow-y-auto bg-light-blue rounded-xl shadow-xl border border-slate-700/50">
            <div
                v-for="field in fields"
                :key="field.key"
                class="group px-3 py-2 hover:bg-transparent-dark"
            >
                <label class="text-sm text-gray-400">
                    {{ field.label }}
                </label>
                <div class="flex items-center gap-3 mt-1">
                    <!-- Display -->
                    <template v-if="editingField !== field.key">
                        <span class="flex-1 font-semibold text-gray-100 text-sm">
                            <template v-if="moneyFields.includes(field.key)">
                                UGX.
                                {{
                                    Number(loan[0][field.key]).toLocaleString(
                                        'en-US',
                                        {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }
                                    )
                                }}
                            </template>
                            <template v-else>
                                {{ loan[0][field.key] || '-' }}
                            </template>
                        </span>
                        <button
                            @click="startEditing(field.key)"
                            class="opacity-0 group-hover:opacity-100 transition"
                        >
                            <PencilIcon class="w-4 h-4 text-sky-400"/>
                        </button>
                    </template>
                    <!-- Edit -->
                    <template v-else>
                        <input
                            :type="field.type"
                            v-model="form[field.key]"
                            class="flex-1 rounded-md text-gray-900 text-sm"
                        />
                        <button @click="saveEditing(field.key)">
                            <CheckIcon class="w-5 h-5 text-green-400"/>
                        </button>
                        <button @click="cancelEditing">
                            <XMarkIcon class="w-5 h-5 text-red-400"/>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
