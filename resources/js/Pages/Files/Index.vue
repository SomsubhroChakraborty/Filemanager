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

        const navigateTo = (index) => {
    const parts = currentPath.value.split('/').filter(Boolean)
    const newPath = '/' + parts.slice(0, index + 1).join('/')

    currentPath.value = newPath
    router.get('/files', { path: newPath })
}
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
<div class="flex h-screen bg-gray-900 text-gray-200">

    <!-- Sidebar -->
    <div class="w-64 bg-gray-800 shadow-lg p-4">
        <h2 class="text-xl font-bold mb-6 text-green-400">My Drive</h2>

        <div class="flex flex-col gap-3">
            <button @click="showUploadModal = true"
                class="bg-green-600 hover:bg-green-700 text-white p-2 rounded">
                ⬆ Upload
            </button>

            <button @click="showFolderModal = true"
                class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded">
                + New Folder
            </button>
        </div>
    </div>

    <!-- Main -->
    <div class="flex-1 p-6 overflow-auto">

        <!-- Breadcrumb -->
        <div class="mb-4 flex items-center gap-2 text-sm text-gray-400">
            <span class="cursor-pointer hover:text-white"
                  @click="router.get('/files', { path: '/' })">
                Root
            </span>

            <template v-for="(part, index) in currentPath.split('/').filter(Boolean)" :key="index">
                <span>/</span>
                <span class="cursor-pointer hover:text-white"
                      @click="navigateTo(index)">
                    {{ part }}
                </span>
            </template>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">

            <div v-for="f in files"
                :key="f.id"
                class="bg-gray-800 rounded-xl p-4 hover:bg-gray-700 hover:scale-105 transition shadow">

                <!-- Icon + Name -->
                <div @click="f.type === 'folder' && openFolder(f)"
                     class="flex flex-col items-center text-center cursor-pointer">

                    <div class="text-5xl mb-2">
                        <span v-if="f.type === 'folder'" class="text-yellow-400">📁</span>
                        <span v-else class="text-gray-300">📄</span>
                    </div>

                    <p class="text-sm font-semibold truncate w-full">
                        {{ f.name }}
                    </p>
                </div>

                <!-- Actions -->
                <div class="flex justify-between mt-3 text-xs">

                    <a v-if="f.file_path"
                       :href="`/storage/${f.file_path}`"
                       target="_blank"
                       class="text-green-400 hover:underline">
                        Open
                    </a>

                    <button @click="router.delete(`/files/${f.id}`)"
                        class="text-red-400 hover:underline">
                        Delete
                    </button>

                </div>
            </div>

            <!-- Empty -->
            <div v-if="files.length === 0"
                 class="col-span-full text-center text-gray-500">
                Empty folder 😶
            </div>

        </div>

    </div>
</div>

<!-- Folder Modal -->
<Modal :show="showFolderModal" @close="showFolderModal = false">
    <div class="p-6 bg-gray-800 text-gray-200 rounded">
        <h2 class="text-lg font-bold mb-4">Create Folder</h2>

        <input v-model="folderName"
            type="text"
            placeholder="Folder name"
            class="w-full bg-gray-700 border border-gray-600 p-2 rounded mb-4 text-white"/>

        <button @click="createFolder"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Create
        </button>
    </div>
</Modal>

<!-- Upload Modal -->
<Modal :show="showUploadModal" @close="showUploadModal = false">
    <div class="p-6 bg-gray-800 text-gray-200 rounded">
        <h2 class="text-lg font-bold mb-4">
            Upload File
            <i class="pi pi-upload ml-2 text-green-400"></i>
        </h2>

        <input type="file"
            @change="e => file = e.target.files[0]"
            class="mb-4 text-gray-300"/>

        <button @click="uploadFile"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Upload
        </button>
    </div>
</Modal>

</AuthenticatedLayout>
</template>