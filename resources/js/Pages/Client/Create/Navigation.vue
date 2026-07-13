<script setup>
import {
    UserCircleIcon,
    BanknotesIcon,
    UsersIcon,
    TruckIcon,
    PaperAirplaneIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    step: Number,
    maxStep: Number
});

const emit = defineEmits(['update:step']);

const goToStep = (target) => {
    if (target <= props.maxStep) {
        emit('update:step', target);
    }
};
</script>

<template>
<div class="flex flex-row items-center md:justify-center gap-2 md:gap-4 sm:gap-2 font-bold">
    <!-- Step 1 -->
    <button
        @click="goToStep(1)"
        :disabled="maxStep < 1"
        class="bg-nav-blue w-full md:w-fit p-2 text-sm tracking-tighter rounded-md flex items-center transition"
        :class="[
            step === 1 ? 'bg-transparent-dark' : '',
            maxStep < 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-transparent-dark'
        ]"
    >
        <span class="text-gray-300 flex items-center">
            1.
            <span class="px-1">Personal</span>
            <span class="hidden md:block">&nbsp;info</span>
        </span>
    </button>

    <!-- Step 2 -->
    <button
        @click="goToStep(2)"
        :disabled="maxStep < 2"
        class="bg-nav-blue w-full md:w-fit p-2 text-sm tracking-tighter rounded-md flex items-center transition"
        :class="[
            step === 2 ? 'bg-transparent-dark' : '',
            maxStep < 2 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-transparent-dark'
        ]"
    >
        <span class="text-gray-300 flex items-center">
            2.
            <span class="px-1">Motor</span>
            <span class="hidden md:block">&nbsp;info</span>
        </span>
    </button>

    <!-- Step 3 -->
    <button
        @click="goToStep(3)"
        :disabled="maxStep < 3"
        class="bg-nav-blue w-full md:w-fit p-2 text-sm tracking-tighter rounded-md flex items-center transition"
        :class="[
            step === 3 ? 'bg-transparent-dark' : '',
            maxStep < 3 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-transparent-dark'
        ]"
    >
        <span class="text-gray-300 flex items-center">
            3.
            <span class="px-1">Referees</span>
            <span class="hidden md:block">&nbsp;info</span>
        </span>
    </button>

    <!-- Step 4 -->
    <button
        @click="goToStep(4)"
        :disabled="maxStep < 4"
        class="bg-nav-blue w-full md:w-fit p-2 text-sm tracking-tighter rounded-md flex items-center transition"
        :class="[
            step === 4 ? 'bg-transparent-dark' : '',
            maxStep < 4 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-transparent-dark'
        ]"
    >
        <span class="text-gray-300 flex items-center">
            4.
            <span class="px-1">Loan</span>
            <span class="hidden md:block">&nbsp;info</span>
        </span>
    </button>

    <!-- Step 5 -->
    <button
        @click="goToStep(5)"
        :disabled="maxStep < 5"
        class="bg-nav-blue w-full md:w-fit p-2 text-sm tracking-tighter rounded-md flex items-center transition"
        :class="[
            step === 5 ? 'bg-transparent-dark' : '',
            maxStep < 5 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-transparent-dark'
        ]"
    >
        <span class="text-gray-300 flex items-center">
            5.
            <span class="px-1">Review</span>
            <span class="hidden md:block">&nbsp;and submit</span>
        </span>
    </button>

</div>
</template>