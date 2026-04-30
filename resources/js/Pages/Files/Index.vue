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

// modal states
const showFolderModal = ref(false)
const showUploadModal = ref(false)

// form states
const folderName = ref('')
const file = ref(null)

// helper to build path
const buildPath = (base, name) => {
    return base === '/' ? `/${name}` : `${base}/${name}`
}

// open folder
const openFolder = (folder) => {
    const newPath = buildPath(folder.path, folder.name)
    currentPath.value = newPath

    router.get('/files', { path: newPath })
}

// go back
const goBack = () => {
    if (currentPath.value === '/') return

    const parts = currentPath.value.split('/').filter(Boolean)
    parts.pop()

    const newPath = '/' + parts.join('/')
    currentPath.value = newPath === '/' ? '/' : newPath

    router.get('/files', { path: newPath })
}

// create folder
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

// upload file
const uploadFile = () => {
    const formData = new FormData()
    formData.append('name', file.value.name)
    formData.append('path', currentPath.value)
    formData.append('type', 'file')
    formData.append('file', file.value)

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
    <div class="p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold">File Manager</h1>
                <p class="text-sm text-gray-500">{{ currentPath }}</p>
            </div>

            <div class="flex gap-2">
                <button
                    @click="goBack"
                    class="bg-gray-500 text-white px-3 py-2 rounded"
                >
                    Back
                </button>

                <button
                    @click="showFolderModal = true"
                    class="bg-blue-500 text-white px-4 py-2 rounded"
                >
                    + Folder
                </button>

                <button
                    @click="showUploadModal = true"
                    class="bg-green-500 text-white px-4 py-2 rounded"
                >
                    Upload
                </button>
            </div>
        </div>

        <!-- File Table -->
        <div class="bg-white shadow rounded overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Type</th>
                        <th class="p-3">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="f in files"
                        :key="f.id"
                        class="border-b hover:bg-gray-50"
                    >
                        <!-- Name -->
                        <td
                            class="p-3 cursor-pointer"
                            @click="f.type === 'folder' && openFolder(f)"
                        >
                            <span v-if="f.type === 'folder'" class="text-blue-500 font-semibold">
                                📁 {{ f.name }}
                            </span>
                            <span v-else>
                                📄 {{ f.name }}
                            </span>
                        </td>

                        <!-- Type -->
                        <td class="p-3">{{ f.type }}</td>

                        <!-- Actions -->
                        <td class="p-3 flex gap-3">
                            <a
                                v-if="f.file_path"
                                :href="`/storage/${f.file_path}`"
                                target="_blank"
                                class="text-green-600"
                            >
                                Open
                            </a>

                            <button
                                @click="router.delete(`/files/${f.id}`)"
                                class="text-red-600"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>

                    <tr v-if="files.length === 0">
                        <td colspan="3" class="p-4 text-center text-gray-500">
                            Empty folder
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Create Folder Modal -->
        <Modal :show="showFolderModal" @close="showFolderModal = false">
            <div class="p-6">
                <h2 class="text-lg font-bold mb-4">Create Folder</h2>

                <input
                    v-model="folderName"
                    type="text"
                    placeholder="Folder name"
                    class="w-full border p-2 rounded mb-4"
                />

                <button
                    @click="createFolder"
                    class="bg-blue-500 text-white px-4 py-2 rounded"
                >
                    Create
                </button>
            </div>
        </Modal>

        <!-- Upload Modal -->
        <Modal :show="showUploadModal" @close="showUploadModal = false">
            <div class="p-6">
                <h2 class="text-lg font-bold mb-4">Upload File</h2>

                <input
                    type="file"
                    @change="e => file = e.target.files[0]"
                    class="mb-4"
                />

                <button
                    @click="uploadFile"
                    class="bg-green-500 text-white px-4 py-2 rounded"
                >
                    Upload
                </button>
            </div>
        </Modal>

    </div>
</AuthenticatedLayout>
</template>