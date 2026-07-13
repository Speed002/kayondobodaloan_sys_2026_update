<script setup>
import { Head } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import { ref } from 'vue';
import SideNav from '../../Components/SideNav.vue';
import MotorInformation from './Information/MotorInformation.vue';
import LoanInformation from './Information/LoanInformation.vue';
import RefereeInformation from './Information/RefereeInformation.vue';
import PDFDownloads from './Information/PDFDownloads.vue';
import ClientProfile from '../../Components/ClientProfile.vue';
import ProfileNavigation from '../../Components/ProfileNavigation.vue';
defineOptions({ layout: Default })
defineProps({
    client:Object,
    single_motor : Object,
    loan : Object,
    referee : Object,
    files : Object,
})
const activeTab = ref('motor')
const page = 'client_motor'
</script>
<template>
    <div class="p-8 font-sans">
        <div class="max-w-6xl mx-auto flex gap-10">
            <!-- Sidebar -->
            <SideNav :client="client" />
            <!-- Main Content -->
            <div class="flex-1 space-y-6">
                <!-- Profile Header -->
                <ClientProfile :client="client" :single_motor="single_motor"/>
                <!-- Navigation -->
                <ProfileNavigation :page="page" :single_motor="single_motor" :client="client" :referee="referee" :loan="loan" :files="files"/>
            </div>

        </div>
    </div>
</template>