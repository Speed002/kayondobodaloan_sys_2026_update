<script setup>
import { ref } from 'vue';
import { PencilIcon, CheckIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { useForm } from '@inertiajs/vue3'

const props = defineProps({ client: Object });

const fields = [
    { key: 'name', label: 'Name', type: 'text' },
    { key: 'nin', label: 'Nin', type: 'text' },
    { key: 'dob', label: 'Date of birth', type: 'date' },
    { key: 'contact', label: 'Contact', type: 'text' },
    { key: 'occupation', label: 'Occupation', type: 'text' },
    { key: 'residence', label: 'Residence', type: 'text' },
    { key: 'stage_name', label: 'Stage name', type: 'text' },
    { key: 'date_of_agreement', label: 'Date of Agreement', type: 'date' },
    { key: 'father_name', label: "Father's name", type: 'text' },
    { key: 'father_contact', label: "Father's contact", type: 'text' },
    { key: 'mother_name', label: "Mother's name", type: 'text' },
    { key: 'mother_contact', label: "Mother's contact", type: 'text' }
];
const form = useForm(
    Object.fromEntries(fields.map(field => [field.key, props.client[field.key] ?? '']))
);

const editingField = ref(null);

const startEditing = (field) => {
    form[field] = props.client[field];
    editingField.value = field;
};

const cancelEditing = () => {
    editingField.value = null;
};

const saveEditing = (field) => {
    form.patch(
        route('update.client.personal-info', [props.client.id, field]),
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
        <p class="font-bold tracking-tight">Personal information:</p>
        <div class="w-full h-[250px] overflow-y-auto font-sans bg-light-blue rounded-xl shadow-xl border border-slate-700/50">
            <div v-for="field in fields" :key="field.key" class="group px-3 py-2 hover:bg-transparent-dark transition">
                <div class="py-0">
                    <label class="text-sm text-gray-400">
                        {{ field.label }}
                    </label>
                    <div class="flex items-center gap-3 mt-1 text-sm">
                        <!-- Display -->
                        <template v-if="editingField !== field.key">
                            <span class="flex-1 font-semibold text-gray-100">
                                {{ client[field.key] || '-' }}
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
    </div>
</template>

<style>
.bg-light-blue{
    background-color: #1c374d;
}
</style>