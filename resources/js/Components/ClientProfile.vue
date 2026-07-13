<script setup>
import { UserCircleIcon, IdentificationIcon, PhoneIcon, BriefcaseIcon, HomeIcon,} from '@heroicons/vue/24/outline'
import { ArrowUpOnSquareIcon } from '@heroicons/vue/20/solid'
import MultipleDocument from '../Pages/Client/MultipleDocument.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { ref, watch, computed } from 'vue'
const file = ref(null)
const photo = ref(null)

const props = defineProps({
    client: Object,
    single_motor: Object,
    motor: Object,
})
const form = useForm({
    photo: null,
})
const chooseFile = () => {
    file.value.click()
}
const onFileSelected = (event) => {
    const selected = event.target.files[0]
    if (!selected) return
    photo.value = selected
}
watch(photo, (value) => {
    form.photo = value
})
const photoPreview = computed(() => {
    if (!photo.value) return null
    return URL.createObjectURL(photo.value)
})
const uploadPhoto = () => {
    form.post(route('client.photo.update', props.client.id), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            photo.value = null
        }
    })
}
</script>
<template>
<div class=" bg-light-blue rounded-2xl shadow-xl overflow-hidden border border-slate-700/40 ">
    <!-- Cover -->
    <div class="h-24 md:h-32 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
    </div>
    <div class="px-4 md:px-6 pb-6">
        <div class=" -mt-14 md:-mt-16 flex flex-col lg:flex-row lg:items-end gap-5 ">
            <!-- Avatar -->
            <div class="flex flex-col items-center">
                <div class="h-28 w-28 md:h-32 md:w-32 rounded-full bg-slate-800 border-4 border-light-blue shadow-xl overflow-hidden">
                    <img v-if="photoPreview" :src="photoPreview" class="w-full h-full object-cover"/>
                    <img v-else :src="client.avatar_url" class="w-full h-full object-cover"/>
                </div>
                <div class="mt-4 flex overflow-hidden rounded-xl border border-slate-700 bg-nav-blue shadow-lg">
                    <input ref="file" type="file" class="hidden" accept="image/*" @change="onFileSelected">
                    <button type="button" @click="chooseFile" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-300 hover:bg-sky-600 transition">
                        <ArrowUpOnSquareIcon class="w-5 h-5"/>
                        Change Photo
                    </button>
                    <button v-if="photo" @click="uploadPhoto" :disabled="form.processing" class="border-l border-slate-700 px-4 py-2 text-sm bg-sky-600 text-white hover:bg-sky-500 transition disabled:opacity-50">
                        {{ form.processing ? 'Uploading...' : 'Save' }}
                    </button>
                    <Link :href="route('client.show', client)" class="border-l border-slate-700 px-4 py-2 text-sm text-gray-300 hover:bg-sky-600 transition">
                        Profile
                    </Link>
                </div>
            </div>

            <!-- Client Information -->
            <div class="flex-1 w-full">
                <!-- Name + Status -->
                <div class="flex flex-col items-center text-center sm:items-start sm:text-left gap-2">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-white">
                            {{ client.name }}
                        </h1>
                        <span class="w-fit px-3 py-1 rounded-full text-xs bg-emerald-500/20 text-emerald-300">
                            Active
                        </span>
                    </div>
                </div>
                <!-- Details -->
                <div class=" grid  grid-cols-2  gap-x-4  gap-y-4  mt-3  text-sm">
                    <!-- NIN -->
                    <div class="flex items-center gap-2 text-gray-300">
                        <IdentificationIcon class="w-5 h-5 text-sky-400 shrink-0"/>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">
                                NIN
                            </p>
                            <p class="font-semibold text-white truncate">
                                {{ client.nin || '-' }}
                            </p>
                        </div>
                    </div>
                    <!-- Phone -->
                    <div class="flex items-center gap-2 text-gray-300">
                        <PhoneIcon class="w-5 h-5 text-sky-400 shrink-0"/>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">
                                Phone
                            </p>
                            <p class="font-semibold text-white truncate">
                                {{ client.contact || '-' }}
                            </p>
                        </div>
                    </div>
                    <!-- Occupation -->
                    <div class="flex items-center gap-2 text-gray-300">
                        <BriefcaseIcon class="w-5 h-5 text-sky-400 shrink-0"/>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">
                                Occupation
                            </p>

                            <p class="font-semibold text-white truncate">
                                {{ client.occupation || '-' }}
                            </p>
                        </div>
                    </div>
                    <!-- Residence -->
                    <div class="flex items-center gap-2 text-gray-300">
                        <HomeIcon class="w-5 h-5 text-sky-400 shrink-0"/>

                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">
                                Residence
                            </p>

                            <p class="font-semibold text-white truncate">
                                {{ client.residence || '-' }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
            <!-- Documents -->
            <div class=" w-full lg:w-auto lg:ml-auto ">
                <MultipleDocument :client="client" :single_motor="single_motor"/>
            </div>
        </div>
    </div>
</div>
</template>