<script setup lang="ts">
</script>

<template>
    <nav className="relative w-full z-50 shadow-md bg-white">
        <div className="flex justify-left p-2 ms-2">
            <router-link class="p-1 hover:text-violet-700 rounded-md hover:bg-gray-100 hoover:shadow-xl" to="/">Welcome</router-link>
            <router-link class="p-1 hover:text-violet-700 rounded-md hover:bg-gray-100 hoover:shadow-xl ms-2" to="/dashboard">Dashboard</router-link>
            <router-link class="p-1 hover:text-violet-700 rounded-md hover:bg-gray-100 hoover:shadow-xl ms-2" to="/add-ad">Add Advert</router-link>
        </div>
    </nav>
</template>

<style scoped>
</style>
