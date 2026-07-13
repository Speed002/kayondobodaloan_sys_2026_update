<script setup>
import { TrashIcon, TruckIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
defineProps({
    client:Object,
    single_motor : Object,
})
</script>
<template>
    <div class="flex flex-wrap gap-2">
        <Link
            v-for="motor in client.motor"
            :key="motor.id"
            :href="route('client-motor', [client, motor])"
            preserve-scroll
            class="portal bg-nav-blue relative rounded-md p-2 flex flex-col items-center shrink-0"
            :class="{'bg-transparent-dark':motor.id == single_motor?.id}"
        >
            <TruckIcon class="h-5 w-5"/>
            <span class="text-gray-300 text-[0.7rem] font-semibold">
                {{ motor.registration }}
            </span>
        </Link>
    </div>
</template>
<style scoped>
#clone{
    visibility:hidden;
}
.portal:hover > #clone{
    visibility:visible;
    transition:0.1s ease-in;
}
</style>
