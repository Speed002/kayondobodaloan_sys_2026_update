<script setup>
import { Head, Link } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import {  PlusIcon, UserCircleIcon, UsersIcon, ArrowRightIcon} from '@heroicons/vue/24/outline'
import SideNav from '../Components/SideNav.vue'
defineOptions({ layout: Default })
defineProps({
    clients_count: Number,
    latest_clients: Object
})
</script>
<template>
<div class="p-8 font-sans">
    <div class="max-w-6xl mx-auto flex gap-10">
        <!-- Sidebar -->
        <SideNav />
        <!-- Main -->
        <div class="flex-1 space-y-6">
            <!-- Header / Stats + Action -->
            <div class=" bg-light-blue rounded-xl shadow-xl border border-slate-700/50 p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 ">
                <!-- Stats -->
                <div class="flex items-center gap-4">
                    <div class=" p-4 rounded-xl bg-nav-blue border border-slate-700 text-center min-w-[120px] shadow-inner ">
                        <div class="flex justify-center mb-1">
                            <UsersIcon class=" w-5 h-5 text-sky-400 "/>
                        </div>
                        <p class=" text-sky-400 text-2xl font-bold ">
                            {{ clients_count }}
                        </p>
                        <p class="text-xs text-gray-300">
                            Clients
                        </p>
                    </div>
                    <div class="text-sm text-gray-300">
                        <p class="text-gray-200 font-medium">
                            Client Management
                        </p>
                        <p class="text-xs text-gray-400">
                            Total registered clients in system
                        </p>
                    </div>
                </div>
                <!-- Action -->
                <Link :href="route('client.create')" class=" flex items-center gap-2 bg-sky-700 hover:bg-sky-600 text-white px-4 py-2 rounded-md text-sm font-semibold transition shadow-md ">
                    <PlusIcon class="w-4 h-4" />
                    Add Client
                </Link>
            </div>
            <!-- Recent Clients -->
            <div class="bg-light-blue rounded-xl shadow-xl border border-slate-700/50 p-5 space-y-4 ">
                <div class="flex items-center justify-between">
                    <h2 class=" text-sm font-bold text-gray-200 ">
                        Recently Added Clients
                    </h2>
                    <span class="text-xs text-sky-400">
                        Latest
                    </span>
                </div>
                <div v-if="latest_clients?.length" class="space-y-3">
                    <Link v-for="client in latest_clients" :key="client.id" :href="route('client.show', client)" class=" group flex items-center justify-between p-3 rounded-lg bg-nav-blue border border-transparent hover:border-sky-500/40 hover:bg-transparent-dark transition ">
                        <div class="flex items-center gap-3">
                            <div class=" rounded-full bg-slate-700 p-1 ">
                                <div class="h-6 w-6 md:h-6 md:w-6 rounded-full bg-slate-800 border-2 border-light-blue shadow-xl overflow-hidden">
                                    <img :src="client.avatar_url" class="w-full h-full object-cover"/>
                                </div>
                            </div>
                            <div>
                                <p class=" text-sm font-semibold text-gray-200 group-hover:text-white ">
                                    {{ client.name }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    Click to view profile
                                </p>
                            </div>
                        </div>
                        <ArrowRightIcon class=" w-4 h-4 text-sky-400 group-hover:translate-x-1 transition "/>
                    </Link>
                </div>
                <!-- Empty -->
                <div v-else class=" text-sm text-gray-400 flex items-center justify-center py-5 ">
                    No clients found yet.
                </div>
            </div>
        </div>
    </div>
</div>
<Head title="Dashboard" />
</template>