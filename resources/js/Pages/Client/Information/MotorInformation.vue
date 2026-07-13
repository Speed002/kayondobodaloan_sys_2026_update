<script setup>
import { ref } from 'vue';
import { PencilIcon, CheckIcon, XMarkIcon, TrashIcon } from '@heroicons/vue/24/outline';
import { useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    motor: Object,
    client:Object
});

const fields = [
    'registration',
    'type',
    'make',
    'color',
    'chasis',
    'engine',
    'condition',
    'registered_names'
];

const form = useForm(
    Object.fromEntries(
        fields.map(field => [field, props.motor?.[field] ?? ''])
    )
);

const editingField = ref(null);

const startEditing = (field) => {
    form[field] = props.motor[field];
    editingField.value = field;
};

const cancelEditing = () => {
    editingField.value = null;
};

const saveEditing = (field) => {
    form.patch(
        route('update.client.motor-info', [props.motor.id, field]),
        {
            preserveScroll: true,
            onSuccess: () => {
                editingField.value = null;
            }
        }
    );
};

const deleteMotor = () => {
    router.delete(route('delete.cloned.document', props.motor.id), {
        preserveScroll: true,
    })
}
</script>

<template>
    <!-- {{ client.motor.length }} -->
    <div class="w-full space-y-4">
        <p class="font-bold tracking-tight">
            🚲 {{ motor?.registration }}
        </p>
        <div class="w-full h-[250px] overflow-y-auto font-sans bg-light-blue rounded-xl shadow-xl border border-slate-700/50">
            <div v-for="field in fields" :key="field" class="group px-3 py-2 hover:bg-transparent-dark transition">
                <label class="text-sm text-gray-400 capitalize">
                    {{ field.replaceAll('_', ' ') }}
                </label>
                <div class="flex items-center gap-3 mt-1">
                    <!-- Display -->
                    <template v-if="editingField !== field">
                        <span class="flex-1 font-semibold text-gray-100 text-sm">
                            {{ motor[field] || '-' }}
                        </span>
                        <button @click="startEditing(field)" class="opacity-0 group-hover:opacity-100 transition">
                            <PencilIcon class="w-4 h-4 text-sky-400"/>
                        </button>
                    </template>
                    <!-- Edit -->
                    <template v-else>
                        <input
                            type="text"
                            v-model="form[field]"
                            class="flex-1 rounded-md text-gray-900 text-sm"
                        />
                        <button @click="saveEditing(field)">
                            <CheckIcon class="w-5 h-5 text-green-400"/>
                        </button>
                        <button @click="cancelEditing">
                            <XMarkIcon class="w-5 h-5 text-red-400"/>
                        </button>
                    </template>
                </div>
            </div>
        </div>
        <button v-if="client.motor.length > 1" @click="deleteMotor()" class="flex items-center gap-3 text-red-600 text-sm">
            <TrashIcon class="w-4 h-4"/>
            Archive motorcycle
        </button>
    </div>
</template>

