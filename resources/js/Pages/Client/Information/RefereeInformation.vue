<script setup>
import { ref } from 'vue';
import { PencilIcon, CheckIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    referee: Object
});

const fields = [
    { label: 'Referee One Name', key: 'referee_one_name' },
    { label: 'Referee One Contact', key: 'referee_one_contact' },
    { label: 'Referee One Relationship', key: 'referee_one_relationship' },
    { label: 'Referee Two Name', key: 'referee_two_name' },
    { label: 'Referee Two Contact', key: 'referee_two_contact' },
    { label: 'Referee Two Relationship', key: 'referee_two_relationship' },
    { label: 'Stage Chairperson Name', key: 'stage_chairperson_name' },
    { label: 'Stage Chairperson Contact', key: 'stage_chairperson_contact' },
    { label: 'LC Chairperson Name', key: 'lc_chairperson_name' },
    { label: 'LC Chairperson Contact', key: 'lc_chairperson_contact' }
];

const form = useForm(
    Object.fromEntries(
        fields.map(field => [
            field.key,
            props.referee[0][field.key] ?? ''
        ])
    )
);

const editingField = ref(null);

const startEditing = (field) => {
    form[field] = props.referee[0][field];
    editingField.value = field;
};

const cancelEditing = () => {
    editingField.value = null;
};

const saveEditing = (field) => {
    form.patch(
        route('update.client.referee-info', [
            props.referee[0].id,
            field
        ]),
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
        <p class="font-bold">👥 Referees:</p>
        <div class="md:w-full h-[250px] overflow-y-auto bg-light-blue rounded-xl shadow-xl border border-slate-700/50">
            <div
                v-for="field in fields"
                :key="field.key"
                class="group px-3 py-2 hover:bg-transparent-dark transition"
            >
                <label class="text-sm text-gray-400">
                    {{ field.label }}
                </label>

                <div class="flex items-center gap-3 mt-1">

                    <!-- Display -->
                    <template v-if="editingField !== field.key">

                        <span class="flex-1 text-gray-100 font-semibold text-sm">
                            {{ referee[0][field.key] || '-' }}
                        </span>

                        <button
                            @click="startEditing(field.key)"
                            class="opacity-0 group-hover:opacity-100 transition"
                        >
                            <PencilIcon class="w-4 h-4 text-sky-400"/>
                        </button>

                    </template>


                    <!-- Editing -->
                    <template v-else>

                        <input
                            type="text"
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
