<script setup lang="ts">
import { HomeIcon, InformationCircleIcon, UsersIcon, UserPlusIcon, UserCircleIcon} from '@heroicons/vue/20/solid';
import { Head, Link } from '@inertiajs/vue3';
import route from 'ziggy-js';
defineProps({
    client:Object
})
</script>
<template>
<!-- Side navigation -->
<div class="space-y-6 md:space-y-6 sm:space-y-6 hidden md:block sm:hidden">
    <!-- Main Navigation -->
    <ul class="space-y-2">
        <li>
            <Link :href="route('dashboard')" class=" group flex items-center space-x-2 rounded-md px-2 py-1 text-gray-300 hover:text-white hover:bg-transparent-dark transition ">
                <HomeIcon class=" h-4 w-4 text-sky-400 group-hover:text-sky-300 transition "/>
                <span class="text-sm">
                    Dashboard
                </span>
            </Link>
        </li>
        <li>
            <Link :href="route('clients')" class=" group flex items-center space-x-2 rounded-md px-2 py-1 text-gray-300 hover:text-white hover:bg-transparent-dark transition ">
                <UsersIcon class=" h-4 w-4 text-sky-400 group-hover:text-sky-300 transition "/>
                <span class="text-sm">
                    Clients
                </span>
            </Link>
        </li>
        <li>
            <Link :href="route('client.create')" class=" group flex items-center space-x-2 rounded-md px-2 py-1 text-gray-300 hover:text-white hover:bg-transparent-dark transition ">
                <UserPlusIcon class=" h-4 w-4 text-sky-400 group-hover:text-sky-300 transition "/>
                <span class="text-sm">
                    Create client
                </span>
            </Link>
        </li>
    </ul>
    <!-- Client Section -->
    <ul v-if="client" class=" space-y-2 border-t border-slate-600/70 pt-4 ">
        <!-- Client Identity -->
        <li class=" flex flex-row items-center bg-light-blue/40 rounded-lg px-2 py-2 ">
            <div class=" text-sm text-gray-300 md:text-md sm:text-xs font-semibold flex flex-row items-center gap-2 ">
                <UserCircleIcon class=" h-5 w-5 text-sky-400 "/>
                <span class=" md:text-[15px] font-bold tracking-tighter text-white ">
                    {{ client.name }}
                </span>
            </div>
        </li>
    </ul>
</div>
<Head :title="client ? client.name : 'Client'" />
</template>
<style scoped>
li{
    font-size: 12px !important;
}
</style>