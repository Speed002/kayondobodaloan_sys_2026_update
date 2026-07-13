<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import Modal from '@/Components/Modal.vue'
import { DocumentDuplicateIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    client: Object
})
const emit = defineEmits([
    'close'
])
const form = useForm({
    id: props.client.id,
    registration: ''
})
const cloneClient = () => {
    form.post(route('client.clone.store'), {
        preserveScroll: true,
        onSuccess: () => {
            // reset form
            form.reset()
            // close modal
            emit('close')
        }
    })
}

</script>
<template>
    <Modal class="max-w-md overflow-hidden rounded-2xl bg-light-blue border border-slate-700/50 shadow-2xl">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-slate-700/50">
            <div class="flex items-center gap-3">

                <div class="h-10 w-10 rounded-xl bg-sky-500/20 flex items-center justify-center">
                    <DocumentDuplicateIcon class="w-5 h-5 text-sky-400"/>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Clone Client
                    </h2>

                    <p class="text-xs text-gray-400">
                        Create a new client record from this one
                    </p>
                </div>

            </div>
        </div>


        <!-- Body -->
        <form 
            class="p-6 space-y-6"
            @submit.prevent="cloneClient"
        >

            <!-- Client Info -->
            <div class="rounded-xl bg-nav-blue border border-slate-700 p-4">

                <p class="text-xs text-gray-400">
                    Current Client
                </p>

                <p class="mt-1 font-semibold text-white">
                    {{ client.name }}
                </p>


                <div class="flex items-center gap-2 mt-2">

                    <span class="text-xs text-gray-400">
                        Registration:
                    </span>

                    <span class="text-xs font-semibold text-sky-400">
                        {{ client.motor[0].registration }}
                    </span>

                </div>

            </div>



            <!-- Information -->
            <div class="rounded-xl bg-sky-500/10 border border-sky-500/20 p-4">

                <p class="text-sm text-gray-300 leading-relaxed">
                    Enter a new registration number for the cloned client.
                    Other client information can be edited later from the profile page.
                </p>

            </div>



            <input 
                type="hidden" 
                v-model="form.id"
            >



            <!-- Input -->
            <div class="space-y-2">

                <label class="text-sm font-medium text-gray-300">
                    New Registration Number
                </label>


                <input
                    type="text"
                    v-model="form.registration"
                    placeholder="Example: UFF 044K"
                    class="
                        w-full
                        rounded-xl
                        bg-transparent-dark
                        border
                        border-slate-600
                        px-4
                        py-3
                        text-sm
                        text-white
                        placeholder-gray-500
                        focus:border-sky-500
                        focus:ring-2
                        focus:ring-sky-500/20
                        outline-none
                        transition
                    "
                >


                <div 
                    v-if="form.errors.registration"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.registration }}
                </div>

            </div>



            <!-- Actions -->
            <button
                type="submit"
                :disabled="form.processing"
                class="
                    w-full
                    rounded-xl
                    bg-sky-600
                    hover:bg-sky-500
                    py-3
                    text-sm
                    font-semibold
                    text-white
                    transition
                    disabled:opacity-50
                "
            >

                <span v-if="form.processing">
                    Cloning...
                </span>

                <span v-else>
                    Continue
                </span>

            </button>


        </form>

    </Modal>


    <Head title="Clone Client"/>

</template>
