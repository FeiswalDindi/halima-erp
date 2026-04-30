<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
    <h1 class="text-2xl font-bold mb-4">Welcome back, {{ $page.props.auth.user.name }}!</h1>

    <div class="grid grid-cols-2 gap-4">
        <div class="bg-indigo-50 dark:bg-indigo-900/20 p-4 rounded-lg border border-indigo-100 dark:border-indigo-800">
            <p class="text-sm text-indigo-500 font-semibold uppercase tracking-wider">Your Role</p>
            <p class="text-lg font-bold">{{ $page.props.auth.user.role.name }}</p>
        </div>

        <div class="bg-emerald-50 dark:bg-emerald-900/20 p-4 rounded-lg border border-emerald-100 dark:border-emerald-800">
            <p class="text-sm text-emerald-500 font-semibold uppercase tracking-wider">Assigned Branch</p>
            <p class="text-lg font-bold">{{ $page.props.auth.user.branch.name }}</p>
        </div>
    </div>
</div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
