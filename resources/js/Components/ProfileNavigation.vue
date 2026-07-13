<script setup>
import { ref, watch, computed } from 'vue';
import PersonalInformation from '../Pages/Client/Information/PersonalInformation.vue';
import OtherFiles from '../Pages/Client/Information/OtherFiles.vue';
import RefereeInformation from '../Pages/Client/Information/RefereeInformation.vue';
import PDFDownloads from '../Pages/Client/Information/PDFDownloads.vue';
import LoanInformation from '../Pages/Client/Information/LoanInformation.vue';
import MotorInformation from '../Pages/Client/Information/MotorInformation.vue';

import {
    UserIcon,
    FolderIcon,
    TruckIcon,
    BanknotesIcon,
    UsersIcon,
    DocumentTextIcon,
    MapPinIcon,
    ArrowsRightLeftIcon
} from '@heroicons/vue/24/outline';


const props = defineProps({
    client: Object,
    motor: Object,
    loan: Object,
    referee: Object,
    files: Object,
    single_motor: Object,
    page: String
});


// Desktop + Mobile tabs
const personal_tabs = [
    {
        key: 'personal',
        label: 'Personal Info',
        icon: UserIcon
    },
    {
        key: 'files',
        label: 'Files',
        icon: FolderIcon
    }
];


const motor_tabs = [
    {
        key: 'motor',
        label: 'Motorcycle',
        icon: TruckIcon
    },
    {
        key: 'loan',
        label: 'Loan',
        icon: BanknotesIcon
    },
    {
        key: 'referee',
        label: 'Referees',
        icon: UsersIcon
    },
    {
        key: 'documents',
        label: 'Documents',
        icon: DocumentTextIcon
    }
];


const tabs = computed(() => {
    return props.page === 'client_dashboard'
        ? personal_tabs
        : motor_tabs;
});


// Persist active tab
const storageKey = `client-tab-${props.client.id}-${props.page}`;

const defaultTab =
    props.page === 'client_dashboard'
        ? 'personal'
        : 'motor';


const activeTab = ref(
    localStorage.getItem(storageKey) || defaultTab
);


watch(activeTab, (value) => {
    localStorage.setItem(storageKey, value);
});

// Mobile tab scrolling
const mobileTabs = ref(null);
const scrollTabs = (direction) => {
    if (!mobileTabs.value) return;

    mobileTabs.value.scrollBy({
        left: direction === 'left' ? -150 : 150,
        behavior: 'smooth'
    });
};

</script>

<template>

    <!-- Navigation -->
    <div class="hidden md:flex flex-wrap items-center gap-4 mb-5">
        <!-- Tabs -->
        <div
            class="
                flex items-center gap-2 
                p-1 
                rounded-xl 
                bg-nav-blue 
                shadow-inner
                overflow-x-auto
                max-w-full
                scrollbar-hide
            "
        >

            <button
                v-for="tab in tabs"
                :key="tab.key"
                @click="activeTab = tab.key"
                class="
                    group 
                    flex 
                    items-center 
                    gap-2 
                    px-4 
                    py-2 
                    rounded-lg 
                    text-sm 
                    transition-all 
                    duration-200
                    shrink-0
                    whitespace-nowrap
                "
                :class="activeTab === tab.key
                    ? 'bg-sky-600 text-white shadow-lg shadow-sky-900/30'
                    : 'text-gray-300 hover:bg-transparent-dark hover:text-white'"
            >

                <component
                    :is="tab.icon"
                    class="w-4 h-4 transition"
                    :class="activeTab === tab.key
                        ? 'text-white'
                        : 'text-sky-400 group-hover:text-white'"
                />

                <span>
                    {{ tab.label }}
                </span>

            </button>

        </div>
        <!-- Actions -->
        <div class="ml-auto md:hidden lg:flex flex items-center gap-2">
            <button
                title="View Transactions"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm
                       bg-nav-blue text-gray-300
                       hover:bg-transparent-dark hover:text-white
                       transition"
            >
                <ArrowsRightLeftIcon class="w-4 h-4 text-sky-400"/>
                Transactions
            </button>
            <button
                title="View Real-time Location"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm
                       bg-nav-blue text-gray-300
                       hover:bg-transparent-dark hover:text-white
                       transition"
            >
                <MapPinIcon class="w-4 h-4 text-emerald-400"/>
                Location
            </button>
        </div>
    </div>

    <div class="md:hidden flex items-center gap-2 mb-5">
        <!-- Left button -->
        <button @click="scrollTabs('left')" class="shrink-0 p-2 rounded-lg bg-nav-blue text-sky-400">
            ‹
        </button>

        <!-- Scrollable tabs -->
        <div ref="mobileTabs" class="md:hidden w-[calc(100vw-110px)] flex-1 flex items-center gap-2 overflow-x-auto overflow-y-hidden bg-nav-blue rounded-xl p-1 scrollbar-hide">
            <button v-for="tab in tabs" :key="tab.key" @click="activeTab = tab.key" class=" shrink-0 whitespace-nowrap flex items-center gap-2 px-4 py-2 rounded-lg text-sm transition" :class="
                    activeTab === tab.key
                    ? 'bg-sky-600 text-white'
                    : 'text-gray-300 hover:bg-transparent-dark'
                ">
                <component :is="tab.icon" class="w-4 h-4"/>
                {{ tab.label }}
            </button>
            <button
                title="View Transactions"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm
                       bg-nav-blue text-gray-300
                       hover:bg-transparent-dark hover:text-white
                       transition"
            >
                <ArrowsRightLeftIcon class="w-4 h-4 text-sky-400"/>
                Transactions
            </button>
            <button
                title="View Real-time Location"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm
                       bg-nav-blue text-gray-300
                       hover:bg-transparent-dark hover:text-white
                       transition"
            >
                <MapPinIcon class="w-4 h-4 text-emerald-400"/>
                Location
            </button>
        </div>
        <!-- Right button -->
        <button @click="scrollTabs('right')" class="shrink-0 p-2 rounded-lg bg-nav-blue text-sky-400"
        >
        ›
        </button>
    </div>
    <!-- Content -->

    <div class="rounded-xl">

        <div v-if="page === 'client_dashboard'">

            <PersonalInformation
                v-if="activeTab === 'personal'"
                :client="client"
            />


            <OtherFiles
                v-if="activeTab === 'files'"
                :files="files"
                :client="client"
            />

        </div>


        <div v-else>


            <MotorInformation
                v-if="activeTab === 'motor'"
                :motor="single_motor"
                :client="client"
            />


            <LoanInformation
                v-if="activeTab === 'loan'"
                :loan="loan"
            />


            <RefereeInformation
                v-if="activeTab === 'referee'"
                :referee="referee"
            />


            <PDFDownloads
                v-if="activeTab === 'documents'"
                :client="client"
                :motor="single_motor"
                :loan="loan"
                :referee="referee"
            />

        </div>

    </div>

</template>


<style scoped>

button{
    font-size:14px;
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    scrollbar-width: none;
}

</style>