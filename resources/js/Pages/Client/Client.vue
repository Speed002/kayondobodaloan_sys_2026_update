<script setup>
import { Head, router } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import SideNav from '../../Components/SideNav.vue';
import ClientProfile from '../../Components/ClientProfile.vue';
import ProfileNavigation from '../../Components/ProfileNavigation.vue';
import { TrashIcon } from '@heroicons/vue/20/solid';

defineOptions({ layout: Default })
const props = defineProps({
    client:Object,
    files : Object
})

const deleteClient = () => {
    router.get(route('delete.client.index', props.client.id))
}

const page = 'client_dashboard'
</script>
<template>
    <!-- {{ clien }} -->
    <div class="p-8 font-sans">
        <div class="max-w-6xl mx-auto flex gap-10">
            <SideNav :client="client"/>
            <!-- main content -->
            <div class="flex-1 space-y-6">
                <ClientProfile :client="client"/>
                <!--Profile navigation -->
                <ProfileNavigation :page="page" :client="client" :files="files"/>
                <button @click="deleteClient()" class="flex items-center gap-3 text-red-600 text-sm">
                    <TrashIcon class="w-4 h-4"/>
                    Archive client
                </button>
            </div>
        </div>
    </div>
    <Head :title="client.name" />
</template>
