<script setup>
import { router, usePage, Link } from '@inertiajs/vue3';
import { reactive, ref, computed } from 'vue'
import { createUpload } from '@mux/upchunk'
import { ArrowUpOnSquareIcon } from '@heroicons/vue/20/solid';
const props = defineProps({
    files:Object,
    client:Object
})
// console.log(props.client)
const file = ref(null)

const initialState = {
    file: null,
    uploader: null,
    progress: 0,
    uploading: false,
    error: null,
}
const selectedFileName = ref('Select file to upload')

const chooseFile = () => {
    file.value.click()
}

const onFileSelected = (e) => {
    if (e.target.files.length) {
        selectedFileName.value = e.target.files[0].name
    }
    // console.log(selectedFileName.value)
}

const state = reactive({
    ...initialState,
    formattedProgress: computed(() => Math.round(state.progress)),
    reset: () => {
        Object.assign(state, initialState)
    }
})

const cancel = () => {
    state.uploader.abort()
}

const UploadFile = () => {
    // console.log(123);
    state.file = file.value.files[0]
    // console.log(state.file)
    if (!state.file) {
        return
    }
    console.log(route('files.store', props.client.id))
    state.uploader = createUpload({
        endpoint: route('files.store', props.client),
        headers: {
            'X-CSRF-TOKEN': usePage().props.csrf_token
        },
        method: 'post',
        file: state.file,
        chunkSize: 10 * 1024 // 10mb
    })
    // console.log(123)
    state.uploader.on('attempt', () => {
        state.error = null
        state.uploading = true
    })

    state.uploader.on('progress', (p) => {
        state.progress = p.detail
    })

    state.uploader.on('success', () => {
        state.reset()
        // Reset the hidden file input
        file.value.value = ''
        // Reset the displayed filename
        selectedFileName.value = 'Select file to upload'
        router.reload({
            only: ['files'],
            preserveScroll: true
        })
    })
    state.uploader.on('error', (error) => {
        state.error = error.detail.message
    })
}

</script>
<template >
    <div class="w-full space-y-4">
        <!-- {{ files }} -->
        <h2 class="text-md font-bold tracking-tight">Upload and download client files here</h2>
        <form v-on:submit.prevent="UploadFile" class="flex flex-col space-y-3 border border-dashed border-sky-500 p-2 rounded-md">
            <div class="flex items-center gap-2">
                <input ref="file" type="file" class="hidden" @change="onFileSelected">
                <button
                    type="button"
                    @click="chooseFile"
                    class="flex-1 rounded-md p-2 flex items-center gap-2 text-sm text-gray-400 hover:border-sky-500 hover:text-sky-500"
                >
                    <ArrowUpOnSquareIcon class="h-5 w-5"/>
                    <span class="truncate">
                        {{ selectedFileName }}
                    </span>
                </button>

                <button type="submit" class="bg-nav-blue rounded-md px-4 py-2 text-sm text-gray-300 hover:bg-transparent-dark">
                    Upload
                </button>
            </div>
            <div v-if="state.uploading" class="space-y-2">
                <div class="bg-gray-100 shadow-inner h-3 rounded overflow-hidden">
                    <div class="bg-sky-500 h-full transition-all duration-200" v-bind:style="{ width: state.progress + '%' }"></div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <button type="button" class="text-sm text-sky-500" v-if="!state.uploader.paused" v-on:click="state.uploader.pause()">Pause</button>
                        <button type="button" class="text-sm text-sky-500" v-if="state.uploader.paused" v-on:click="state.uploader.resume()">Resume</button>

                        <button type="button" class="text-sm text-sky-500" v-on:click="cancel">Cancel</button>
                    </div>
                    <div class="text-sm">
                        {{ state.formattedProgress }}%
                    </div>
                </div>
                <div v-if="state.error" class="text-sm text-rose-700">
                    {{ state.error }}
                </div>
            </div>
        </form>
        <div v-if="files.length" class="w-full h-[250px] overflow-y-auto bg-light-blue rounded-xl shadow-xl border border-slate-700/50 p-3">
            <div v-for="file in files" :key="file.id" class="p-2 border-b border-gray-600 last:border-b-0">
                <div class="flex items-center justify-between">
                    <span>{{ file.file_path.slice(0, 30) }}{{ file.file_path.length > 30 ? '...' : '' }}</span>
                    <a :href="route('files.download', file.id)" class="text-sm text-sky-500">
                        Download
                    </a>
                </div>
            </div>
        </div>
        <div v-else class="bg-transparent-dark p-3 rounded-md text-sm">
            No files found. Please select and upload a file.
        </div>
    </div>
</template>

