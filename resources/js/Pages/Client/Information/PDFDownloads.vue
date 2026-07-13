<script setup>
// import { ArrowDownIcon } from '@heroicons/vue/24/outline';

defineProps({
    client:Object,
    motor:Object,
    loan:Object,
    referee:Object,
})
</script>

<template>
    <div class="w-full space-y-4">  
        <p class="mb-3 text-sm font-bold">📄 PDF Downloads for <span class="text-sky-500">{{motor.registration}}</span> (click to download)</p>
        <div class="md:w-full h-[250px] overflow-y-auto bg-light-blue rounded-xl shadow-xl border border-slate-700/50 -space-y-2 flex flex-col gap-4 p-3 text-sm">
            <a :href="route('english.document', motor.id)" class="bg-nav-blue w-fit px-2 py-2 rounded-md tracking-tight shadow-lg flex items-center hover:bg-transparent-dark">
                📄
                English Agreement
            </a>
            <a :href="route('luganda.document', motor.id)" class="bg-nav-blue w-fit px-2 py-2 rounded-md tracking-tight shadow-lg flex items-center shadow-lg flex items-center hover:bg-transparent-dark">
                 📄
                Luganda Agreement
            </a>
            <a :href="route('take-over.document', motor.id)" class="bg-nav-blue w-fit px-2 py-2 rounded-md tracking-tight shadow-lg flex items-center shadow-lg flex items-center hover:bg-transparent-dark">
                 📄
                Take-Over Form
            </a>
            <a :href="route('online-hirer-form.document', motor.id)" class="bg-nav-blue w-fit px-2 py-2 rounded-md tracking-tight shadow-lg flex items-center shadow-lg flex items-center hover:bg-transparent-dark">
                 📄
                Online-Hirer Form
            </a>
        </div>
    </div>
</template>
