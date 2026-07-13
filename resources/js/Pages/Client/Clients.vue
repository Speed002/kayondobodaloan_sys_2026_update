<script setup>
import { Head, router  } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import ClientCard from './ClientCard.vue';
import _debounce from 'lodash.debounce';
import { ref, watch } from 'vue';
import Pagination from '../../Components/Pagination.vue';
import SideNav from '../../Components/SideNav.vue';
import debounce from 'lodash.debounce'
defineOptions({ layout: Default })
const props = defineProps({
    clients:Object,
    search:String
})

const searchQuery = ref(props.search ?? '');

const debouncedSearch = debounce((value) => {
    router.get(route('clients'), { search: value }, 
    { preserveState: true, replace: true, preserveScroll: true });
}, 300);

watch(searchQuery, (value) => {
    debouncedSearch(value);
})
</script>
<template>
    <div class="p-8 font-sans">
        <div class="max-w-6xl mx-auto flex flex-row gap-16">
            <SideNav class="hidden md:block"/>
            <div class="space-y-6 flex-1">
                <input
                    type="search"
                    id="search"
                    class="w-full rounded-xl border-gray-300 text-sm focus:ring focus:ring-indigo-200"
                    v-model="searchQuery"
                    placeholder="Search clients here..."
                />
                <div v-if="clients" class="space-y-6">
                    <!-- Clients Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                        <ClientCard v-for="client in clients.data" :key="client.id" :client="client"/>
                    </div>
                    <Pagination :pagination="clients.meta"/>
                </div>
                <div v-else class="text-gray-500 text-sm">
                    No clients yet, please create!
                </div>
            </div>
        </div>
    </div>

    <Head title="Clients" />
</template>
