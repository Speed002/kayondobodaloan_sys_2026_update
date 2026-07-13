<script setup>
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import { TrashIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    client:Object
})
const deleteClient = () => {
    router.delete(route('delete.client', `${props.client.id}`))
}
</script>
<template>
    <Modal class="max-w-md overflow-hidden rounded-2xl bg-light-blue border border-slate-700/50 shadow-2xl">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-slate-700/50">

            <div class="flex items-center gap-3">

                <div class="h-10 w-10 rounded-xl bg-rose-500/20 flex items-center justify-center">
                    <TrashIcon class="w-5 h-5 text-rose-400"/>
                </div>


                <div>
                    <h2 class="text-lg font-bold text-white">
                        Delete Client
                    </h2>

                    <p class="text-xs text-gray-400">
                        This action cannot be undone
                    </p>
                </div>

            </div>

        </div>



        <!-- Body -->
        <form 
            class="p-6 space-y-6"
            @submit.prevent="deleteClient"
        >


            <!-- Warning -->
            <div class="rounded-xl bg-rose-500/10 border border-rose-500/20 p-4">

                <p class="text-sm text-gray-300 leading-relaxed text-center">

                    You are about to permanently remove:

                </p>


                <p class="mt-2 text-center font-bold text-white">
                    {{ client.name }}
                </p>


                <p class="mt-1 text-center text-xs text-rose-300">
                    All client information, documents and records will be deleted.
                </p>

            </div>



            <!-- Confirmation -->
            <div class="text-center">

                <p class="text-sm text-gray-400">
                    Please confirm your choice before continuing.
                </p>

            </div>



            <!-- Button -->

            <button
                type="submit"
                class="
                    w-full
                    rounded-xl
                    bg-rose-600
                    hover:bg-rose-500
                    py-3
                    text-sm
                    font-semibold
                    text-white
                    transition
                    disabled:opacity-50
                "
            >

                Delete Client

            </button>


        </form>


    </Modal>


    <Head title="Delete Client"/>

</template>
