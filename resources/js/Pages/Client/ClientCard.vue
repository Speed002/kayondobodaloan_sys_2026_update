<script setup>
import { UserCircleIcon, DocumentDuplicateIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
defineProps({
    client:Object
})
</script>
<template>
<Link :href="route('client.show', client)" class="relative">
    <!-- Fake Background Copy -->
    <div v-if="client.motor.length > 1">
        <div class=" absolute bottom-4 left-0 w-full h-full bg-slate-700 rounded-xl scale-90 opacity-60 shadow-lg "></div>
        <div class=" absolute bottom-2 left-0 w-full h-full bg-slate-600 rounded-xl scale-95 opacity-70 "></div>
    </div>
    <!-- Main Card -->
    <div class=" portal relative rounded-sm flex flex-col items-center bg-light-blue rounded-xl shadow-xl border border-slate-600/60 hover:border-sky-500/50 hover:shadow-sky-900/30 transition-all duration-200 ">
        <!-- Clone Button -->
        <Link :href="route('client.clone', `${client.id}`)" id="clone" class=" absolute top-1 right-1 bg-cyan-950/80 text-sky-200 text-sm p-1 rounded-md hover:bg-sky-700 hover:text-white transition ">
            <DocumentDuplicateIcon class="h-4 w-4"/>
        </Link>
        <!-- Motor Count -->
        <span v-if="client.motor.length > 1" id="clone" class=" absolute top-7 right-1 bg-cyan-950/80 text-sky-200 text-sm px-2 rounded-md ">
            {{ client.motor.length }}
        </span>
        <!-- Avatar -->
        <div class="h-12 w-12 md:h-12 md:w-12 rounded-full bg-slate-800 border-2 border-light-blue shadow-xl overflow-hidden">
            <img :src="client.avatar_url" class="w-full h-full object-cover"/>
        </div>
        <!-- Client Name -->
        <span class=" md:text-xs sm:text-xs text-xs text-gray-100 font-semibold ">
            {{ client.short_name }}
        </span>
        <!-- Registration -->
        <span class=" md:text-xs sm:text-xs text-xs text-gray-400 ">
            {{ client.motor[0]?.registration
                ? client.motor[0]?.registration
                : '[no-plate]'
            }}
        </span>
        <!-- Documents -->
        <div class="flex items-center space-x-3 mt-1">
            <a :href="route('luganda.document', client.motor[0]?.id)" @click.stop class=" bg-cyan-950 hover:bg-sky-700 text-sky-200 hover:text-white p-1 rounded-md text-xs transition ">
                Luganda
            </a>
            <a :href="route('english.document', client.motor[0]?.id)" @click.stop class=" bg-cyan-950 hover:bg-sky-700 text-sky-200 hover:text-white p-1 rounded-md text-xs transition ">
                English
            </a>
        </div>
    </div>
</Link>
</template>
<style scoped>
.portal{
    background-color: #254660!important;
    padding:18.7px;
    cursor:pointer;
    color:#9ca3af;
}
#clone{
    visibility:hidden;
}
.portal:hover{
    color:#d1d5db;
    transition:0.15s ease-in;
}
.portal:hover > #clone{
    visibility:visible;
    transition:0.15s ease-in;
}
</style>