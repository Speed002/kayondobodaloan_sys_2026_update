<script setup>
import { ref, computed } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import Navigation from './Create/Navigation.vue'
import useStep from '../../composables/useStep'
import PersonalInfoForm from './Create/Forms/PersonalInfoForm.vue'
import MotorInfoForm from './Create/Forms/MotorInfoForm.vue'
import RefereeInfoForm from './Create/Forms/RefereeInfoForm.vue'
import LoanInfoForm from './Create/Forms/LoanInfoForm.vue'
import ReviewForm from './Create/Forms/ReviewForm.vue'
import SideNav from '../../Components/SideNav.vue'
defineOptions({ layout: Default })
const { step, prevStep } = useStep()
// Highest unlocked step
const maxStep = ref(1)
const form = useForm({
    // Personal
    name: '',
    nin: '',
    dob: '',
    contact: '',
    occupation: '',
    residence: '',
    stage_name: '',
    date_of_agreement: '',
    father_name: '',
    father_contact: '',
    mother_name: '',
    mother_contact: '',

    // Motor
    type: '',
    registered_names: '',
    make: '',
    registration: '',
    color: '',
    engine: '',
    chasis: '',
    condition: '',

    // Referees
    referee_one_name:'',
    referee_one_contact:'',
    referee_one_relationship:'',
    referee_two_name:'',
    referee_two_contact:'',
    referee_two_relationship:'',
    stage_chairperson_name:'',
    stage_chairperson_contact:'',
    lc_chairperson_name:'',
    lc_chairperson_contact:'',

    // Loan
    initial_deposit: '',
    weekly_deposit: '',
    agreed_months: '',
    total_weeks: '',
    selling_price: '',
    starting_week_date: '',
    agreement_place: ''
})

const canProceed = computed(() => {
    switch (step.value) {
        case 1:
            return (
                form.name &&
                form.nin &&
                form.dob &&
                form.contact &&
                form.occupation &&
                form.residence &&
                form.stage_name &&
                form.date_of_agreement &&
                form.father_name &&
                form.father_contact &&
                form.mother_name &&
                form.mother_contact
            )

        case 2:
            return (
                form.type &&
                form.registered_names &&
                form.make &&
                form.registration &&
                form.color &&
                form.engine &&
                form.chasis &&
                form.condition
            )

        case 3:
            return (
                form.referee_one_name &&
                form.referee_one_contact &&
                form.referee_one_relationship &&
                form.referee_two_name &&
                form.referee_two_contact &&
                form.referee_two_relationship &&
                form.stage_chairperson_name &&
                form.stage_chairperson_contact &&
                form.lc_chairperson_name &&
                form.lc_chairperson_contact
            )

        case 4:
            return (
                form.initial_deposit &&
                form.weekly_deposit &&
                form.agreed_months &&
                form.total_weeks &&
                form.selling_price &&
                form.starting_week_date &&
                form.agreement_place
            )

        default:
            return true
    }
})
const next = () => {
    if (step.value < 5) {
        step.value++
        if (step.value > maxStep.value) {
            maxStep.value = step.value
        }
    }
}

const goToStep = (target) => {
    if (target <= maxStep.value) {
        step.value = target
    }
}

const createClient = () => {
    form.post(route('store.client'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            step.value = 1
            maxStep.value = 1
        }
    })
}
</script>

<template>
    <div class="p-4 md:p-8 font-sans">
        <div class="max-w-6xl mx-auto flex gap-8">
            <!-- Sidebar -->
            <SideNav class="hidden md:block"/>
            <!-- Main Content -->
            <div class="flex-1 space-y-6">
                <!-- Header -->
                <div
                    class="bg-light-blue rounded-2xl border border-slate-700/50 shadow-xl p-6"
                >
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-white">
                                Create Client
                            </h1>
                            <p class="text-sm text-gray-400 mt-1">
                                Register a new client.
                            </p>
                        </div>
                        <!-- Step Badge -->
                        <div
                            class="px-4 py-2 rounded-xl bg-nav-blue border border-slate-700 text-center"
                        >
                            <p class="text-xs text-gray-400 uppercase tracking-wider">
                                Progress
                            </p>
                            <p class="text-sky-400 font-bold">
                                Step {{ step }} / {{ maxStep }}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Step Navigation -->
                <div
                    class="bg-light-blue rounded-2xl border border-slate-700/50 shadow-xl p-5"
                >
                    <Navigation
                        :step="step"
                        :max-step="maxStep"
                        @update:step="goToStep"
                    />
                </div>
                <!-- Form -->
                <form
                    @submit.prevent="createClient"
                    class="bg-light-blue rounded-2xl border border-slate-700/50 shadow-xl p-6 space-y-6"
                >
                    <PersonalInfoForm
                        v-if="step === 1"
                        :form="form"
                    />
                    <MotorInfoForm
                        v-if="step === 2"
                        :form="form"
                    />
                    <RefereeInfoForm
                        v-if="step === 3"
                        :form="form"
                    />
                    <LoanInfoForm
                        v-if="step === 4"
                        :form="form"
                    />
                    <ReviewForm
                        v-if="step === 5"
                        :form="form"
                    />
                    <!-- Footer -->
                    <div
                        class="pt-6 border-t border-slate-700 flex justify-between items-center"
                    >
                        <button
                            v-if="step > 1"
                            type="button"
                            @click="prevStep"
                            class="px-5 py-2 rounded-lg bg-nav-blue text-gray-300 hover:bg-transparent-dark transition"
                        >
                            ← Previous
                        </button>
                        <div class="ml-auto">
                            <button
                                v-if="step !== 5"
                                type="button"
                                @click="next"
                                :disabled="!canProceed"
                                class="px-6 py-2 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold transition disabled:opacity-40 disabled:cursor-not-allowed"
                            >
                                Next →
                            </button>
                            <button
                                v-else
                                type="submit"
                                class="px-6 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition"
                            >
                                ✓ Create Client
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <Head title="Create Client"/>
</template>