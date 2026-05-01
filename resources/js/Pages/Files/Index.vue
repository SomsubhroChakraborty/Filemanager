<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
    files: Array,
    currentPath: String
})

const currentPath = ref(props.currentPath || '/')

// ---------------- SELECTION ----------------
const selected = ref([])
const lastSelectedIndex = ref(null)

const handleSelect = (event, file, index) => {
    // SHIFT → range select
    if (event.shiftKey && lastSelectedIndex.value !== null) {
        const start = Math.min(lastSelectedIndex.value, index)
        const end = Math.max(lastSelectedIndex.value, index)

        const range = props.files.slice(start, end + 1).map(f => f.id)
        selected.value = Array.from(new Set([...selected.value, ...range]))
    }

    // CTRL / CMD → toggle
    else if (event.ctrlKey || event.metaKey) {
        if (selected.value.includes(file.id)) {
            selected.value = selected.value.filter(id => id !== file.id)
        } else {
            selected.value.push(file.id)
        }
        lastSelectedIndex.value = index
    }

    // NORMAL CLICK
    else {
        selected.value = [file.id]
        lastSelectedIndex.value = index
    }
}

// ---------------- NAVIGATION ----------------
const buildPath = (base, name) => {
    return base === '/' ? `/${name}` : `${base}/${name}`
}

const openFolder = (folder) => {
    const newPath = buildPath(folder.path, folder.name)
    currentPath.value = newPath
    router.get('/files', { path: newPath })
}

const navigateTo = (index) => {
    const parts = currentPath.value.split('/').filter(Boolean)
    const newPath = '/' + parts.slice(0, index + 1).join('/')
    currentPath.value = newPath
    router.get('/files', { path: newPath })
}

// ---------------- ACTIONS ----------------
const deleteSelected = () => {
    if (selected.value.length === 0) return

    router.post('/files/bulk-delete', {
        ids: selected.value
    }, {
        onSuccess: () => selected.value = []
    })
}

// ---------------- MODALS ----------------
const showFolderModal = ref(false)
const showUploadModal = ref(false)

const folderName = ref('')
const file = ref(null)

const createFolder = () => {
    router.post('/files', {
        name: folderName.value,
        path: currentPath.value,
        type: 'folder'
    }, {
        onSuccess: () => {
            showFolderModal.value = false
            folderName.value = ''
        }
    })
}

// ---------------- MULTI UPLOAD ----------------
const uploadFile = () => {
    const formData = new FormData()

    for (let i = 0; i < file.value.length; i++) {
        formData.append('file[]', file.value[i])
    }

    formData.append('path', currentPath.value)
    formData.append('type', 'file')

    router.post('/files', formData, {
        forceFormData: true,
        onSuccess: () => {
            showUploadModal.value = false
            file.value = null
        }
    })
}
</script>

<template>
<AuthenticatedLayout>

<div class="flex h-screen bg-gray-900 text-gray-200">

    <!-- Sidebar -->
    <div class="w-64 bg-gray-800 p-4">
        <h2 class="text-xl font-bold mb-6 text-green-400">My Drive</h2>

        <div class="flex flex-col gap-3">
            <button @click="showUploadModal = true"
                class="bg-green-600 p-2 rounded">
                Upload
            </button>

            <button @click="showFolderModal = true"
                class="bg-blue-600 p-2 rounded">
                New Folder
            </button>
        </div>
    </div>

    <!-- Main -->
    <div class="flex-1 p-6 overflow-auto" @click.self="selected = []">

        <!-- Breadcrumb -->
        <div class="mb-4 text-sm text-gray-400">
            <span @click="router.get('/files', { path: '/' })" class="cursor-pointer">
                Root
            </span>

            <template v-for="(part, index) in currentPath.split('/').filter(Boolean)" :key="index">
                / <span @click="navigateTo(index)" class="cursor-pointer">{{ part }}</span>
            </template>
        </div>

        <!-- ACTION BAR -->
        <div v-if="selected.length > 0"
            class="mb-4 bg-gray-800 p-3 rounded flex justify-between">
            <span>{{ selected.length }} selected</span>

            <button @click="deleteSelected"
                class="bg-red-600 px-3 py-1 rounded">
                Delete
            </button>
        </div>

        <!-- GRID -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">

            <div v-for="(f, index) in files"
                :key="f.id"
                @click="handleSelect($event, f, index)"
                class="bg-gray-800 p-4 rounded-xl cursor-pointer transition"
                :class="selected.includes(f.id) 
                    ? 'bg-blue-600/40 border border-blue-400 scale-105'
                    : 'hover:bg-gray-700 hover:scale-105'">

                <!-- ICON -->
                <div @dblclick="f.type === 'folder' && openFolder(f)"
                     class="flex flex-col items-center">

                    <div class="text-5xl mb-2">
                        <span v-if="f.type === 'folder'">📁</span>
                        <span v-else>📄</span>
                    </div>

                    <p class="text-sm truncate w-full text-center">
                        {{ f.name }}
                    </p>
                </div>

                <!-- ACTION -->
                <div class="flex justify-between mt-2 text-xs">
                    <a v-if="f.file_path"
                       :href="`/storage/${f.file_path}`"
                       target="_blank">
                        Open
                    </a>

                    <button @click.stop="router.delete(`/files/${f.id}`)">
                        Delete
                    </button>
                </div>
            </div>

        </div>

        <div v-if="files.length === 0" class="text-center text-gray-500 mt-10">
            Empty folder
        </div>

    </div>
</div>

<!-- Folder Modal -->
<Modal :show="showFolderModal" @close="showFolderModal = false">
    <div class="p-6 bg-gray-800">
        <input v-model="folderName" placeholder="Folder name"
            class="w-full p-2 mb-4 bg-gray-700"/>

        <button @click="createFolder" class="bg-blue-600 px-4 py-2">
            Create
        </button>
    </div>
</Modal>

<!-- Upload Modal -->
<Modal :show="showUploadModal" @close="showUploadModal = false">
    <div class="p-6 bg-gray-800">
        <input type="file" multiple
            @change="e => file = e.target.files"
            class="mb-4"/>

        <button @click="uploadFile" class="bg-green-600 px-4 py-2">
            Upload
        </button>
    </div>
</Modal>

</AuthenticatedLayout>
</template>