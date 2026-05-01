<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <!-- <template #header>
            <!-- <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Dashboard
            </h2> 
        </template> -->

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-white flex justify-center items-center text-2xl">
                        Welcome {{ $page.props.auth.user.name }}
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-white">
    <div class="p-6 bg-gray-800 rounded-xl shadow">
        <h3 class="text-lg">Total Files</h3>
        <p class="text-3xl font-bold">{{ $page.props.stats.files }}</p>
    </div>

    <div class="p-6 bg-gray-800 rounded-xl shadow">
        <h3 class="text-lg">Folders</h3>
        <p class="text-3xl font-bold">{{ $page.props.stats.folders }}</p>
    </div>

    <!-- <div class="p-6 bg-gray-800 rounded-xl shadow">
        <h3 class="text-lg">Storage Used</h3>
        <p class="text-3xl font-bold">{{ $page.props.stats.storage }} MB</p>
    </div> -->
</div>
    </AuthenticatedLayout>
</template>
